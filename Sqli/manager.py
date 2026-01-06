import subprocess
import time
import sys
import os

IMAGE_NAME = "ctf-glass-echo"
CONTAINER_NAME = "glass_echo_lab"
PORT = 1337

def run_command(command, capture_output=False):
    """Runs a shell command and handles errors."""
    try:
        result = subprocess.run(
            command, 
            shell=True, 
            check=True, 
            stdout=subprocess.PIPE if capture_output else None, 
            stderr=subprocess.PIPE if capture_output else None
        )
        return True
    except subprocess.CalledProcessError as e:
        print(f"[-] Error executing: {command}")
        if capture_output:
            print(e.stderr.decode())
        return False

def build():
    print(f"[*] Building Docker image '{IMAGE_NAME}'...")
    if run_command(f"docker build -t {IMAGE_NAME} ./docker"):
        print(f"[+] Build successful.")
    else:
        print("[-] Build failed. Check your Dockerfile.")
        sys.exit(1)

def start():
    print(f"[*] Starting container '{CONTAINER_NAME}' on port {PORT}...")
    
    # Check if container exists and remove it
    run_command(f"docker rm -f {CONTAINER_NAME}", capture_output=True)
    
    # Run new container
    cmd = f"docker run -d -p {PORT}:80 --name {CONTAINER_NAME} {IMAGE_NAME}"
    if not run_command(cmd):
        sys.exit(1)
    
    print("[*] Container started. Waiting for services to initialize...")
    
    # Health check loop
    url = f"http://localhost:{PORT}"
    attempts = 0
    max_attempts = 30
    
    while attempts < max_attempts:
        try:
            # We use curl here to avoid python requests dependency for the user
            check = subprocess.run(
                f"curl -s -o /dev/null -w '%{{http_code}}' {url}", 
                shell=True, 
                stdout=subprocess.PIPE
            )
            status_code = check.stdout.decode().strip()
            
            if status_code == "200":
                print(f"\n[+] Protocol: Glass Echo is LIVE at {url}")
                print("[+] The 'Legacy Logistics' system is ready for inspection.")
                return
        except Exception:
            pass
            
        sys.stdout.write(".")
        sys.stdout.flush()
        time.sleep(1)
        attempts += 1
        
    print("\n[-] Timeout waiting for container. Check docker logs.")

def stop():
    print(f"[*] Stopping and removing '{CONTAINER_NAME}'...")
    run_command(f"docker rm -f {CONTAINER_NAME}")
    print("[+] Cleaned up.")

if __name__ == "__main__":
    if len(sys.argv) < 2:
        print("Usage: python manager.py [build|start|stop]")
        sys.exit(1)
        
    action = sys.argv[1].lower()
    
    if action == "build":
        build()
    elif action == "start":
        start()
    elif action == "stop":
        stop()
    else:
        print("Unknown command.")