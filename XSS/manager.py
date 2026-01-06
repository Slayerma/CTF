#!/usr/bin/env python3
"""
Protocol: Neon Mirror - Docker Orchestrator
"""

import subprocess
import sys

PROJECT_NAME = "neon-mirror"
CONTAINER_NAME = "neon-mirror-lab"
IMAGE_NAME = "neon-mirror-image"
PORT = 1338

def run_command(command):
    try:
        result = subprocess.run(command, shell=True, check=True,
                                capture_output=True, text=True)
        print(result.stdout)
        return True
    except subprocess.CalledProcessError as e:
        print(f"Error: {e.stderr}")
        return False

def build():
    print(f"[*] Building {IMAGE_NAME}...")
    return run_command(f"docker build -t {IMAGE_NAME} ./docker")

def start():
    print(f"[*] Starting {CONTAINER_NAME} on port {PORT}...")
    stop()
    return run_command(
        f"docker run -d --name {CONTAINER_NAME} -p {PORT}:80 {IMAGE_NAME}"
    )

def stop():
    print(f"[*] Stopping {CONTAINER_NAME}...")
    run_command(f"docker stop {CONTAINER_NAME} 2>/dev/null")
    run_command(f"docker rm {CONTAINER_NAME} 2>/dev/null")
    return True

def status():
    return run_command(f"docker ps -a --filter name={CONTAINER_NAME}")

if __name__ == "__main__":
    commands = {"build": build, "start": start, "stop": stop, "status": status}
    
    if len(sys.argv) < 2 or sys.argv[1] not in commands:
        print("Usage: python manager.py [build|start|stop|status]")
        sys.exit(1)
    
    if commands[sys.argv[1]]() and sys.argv[1] == "start":
        print(f"\n[+] Neon Mirror active at http://localhost:{PORT}")