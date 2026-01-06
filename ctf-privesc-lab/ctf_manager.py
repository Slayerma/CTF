#!/usr/bin/env python3
"""
CTF Manager - Beginner Linux Privilege Escalation Lab
Manages Docker containers for up to 20 simultaneous players
"""

import subprocess
import sys
import signal
import time
import argparse

# Configuration
IMAGE_NAME = "beginner-privesc-ctf"
BASE_PORT = 2200
MAX_PLAYERS = 20
CONTAINER_PREFIX = "ctf_player"

# Global container tracking
containers = {}


def run_command(cmd, capture_output=True):
    """Execute shell command with error handling"""
    try:
        if capture_output:
            result = subprocess.run(
                cmd, 
                shell=True, 
                stdout=subprocess.PIPE, 
                stderr=subprocess.PIPE,
                text=True
            )
        else:
            result = subprocess.run(cmd, shell=True)
        return result
    except Exception as e:
        print(f"[!] Command failed: {e}")
        return None


def build_image():
    """Build the CTF Docker image"""
    print("[+] Building Docker image (this may take a few minutes)...")
    result = run_command(f"docker build -t {IMAGE_NAME} .", capture_output=False)
    
    if result and result.returncode == 0:
        print("[✓] Image built successfully")
        return True
    else:
        print("[-] Failed to build Docker image")
        print("[!] Make sure you're in the directory with the Dockerfile")
        return False


def start_container(player_id):
    """Start a single player container"""
    port = BASE_PORT + player_id - 1
    name = f"{CONTAINER_PREFIX}_{player_id}"
    
    # Check if container already exists
    check = run_command(f"docker ps -a -q -f name=^{name}$")
    if check and check.stdout.strip():
        print(f"[!] Container {name} already exists, removing...")
        run_command(f"docker rm -f {name}")
    
    cmd = (
        f"docker run -d "
        f"--name {name} "
        f"--hostname ctf-player{player_id} "
        f"-p {port}:22 "
        f"--restart unless-stopped "
        f"{IMAGE_NAME}"
    )
    
    result = run_command(cmd)
    if result and result.returncode == 0:
        containers[player_id] = name
        print(f"[+] Player {player_id:2d}: ssh player@localhost -p {port} (password: player123)")
        return True
    else:
        print(f"[-] Failed to start container for Player {player_id}")
        return False


def start_all_containers():
    """Start containers for all players"""
    print(f"[+] Starting {MAX_PLAYERS} player containers...")
    success_count = 0
    
    for i in range(1, MAX_PLAYERS + 1):
        if start_container(i):
            success_count += 1
    
    print(f"\n[✓] Started {success_count}/{MAX_PLAYERS} containers")


def stop_container(player_id):
    """Stop and remove a single container"""
    name = containers.get(player_id)
    if name:
        result = run_command(f"docker rm -f {name}")
        if result and result.returncode == 0:
            containers.pop(player_id, None)
            return True
    return False


def reset_player(player_id):
    """Reset a specific player's container"""
    if player_id not in range(1, MAX_PLAYERS + 1):
        print(f"[-] Invalid player ID: {player_id}")
        return
    
    print(f"[!] Resetting Player {player_id}...")
    stop_container(player_id)
    time.sleep(0.5)
    start_container(player_id)


def reset_all_players():
    """Reset all player containers"""
    print("[!] Resetting ALL players...")
    player_ids = list(containers.keys())
    
    for pid in player_ids:
        stop_container(pid)
    
    time.sleep(1)
    start_all_containers()


def list_players():
    """Display all active players"""
    if not containers:
        print("\n[!] No active containers")
        return
    
    print("\n" + "="*60)
    print(f"{'Player':<10} {'Port':<10} {'Connection Command':<40}")
    print("="*60)
    
    for pid in sorted(containers):
        port = BASE_PORT + pid - 1
        cmd = f"ssh player@localhost -p {port}"
        print(f"Player {pid:<4} {port:<10} {cmd}")
    
    print("="*60)
    print(f"Total active: {len(containers)}/{MAX_PLAYERS}")
    print("Password for all: player123\n")


def cleanup():
    """Stop all containers and exit"""
    if containers:
        print("\n[!] Stopping all containers...")
        for pid in list(containers.keys()):
            stop_container(pid)
        print("[✓] Cleanup complete")
    sys.exit(0)


def signal_handler(sig, frame):
    """Handle CTRL+C gracefully"""
    cleanup()


def show_help():
    """Display available commands"""
    help_text = """
Available commands:
  list              - Show all active players and connection info
  reset <id>        - Reset a specific player (1-20)
  reset all         - Reset all players
  stats             - Show container statistics
  help              - Show this help message
  exit/quit         - Stop all containers and exit
"""
    print(help_text)


def show_stats():
    """Show Docker container statistics"""
    print("\n[+] Container Statistics:")
    for pid in sorted(containers):
        name = containers[pid]
        result = run_command(f"docker stats {name} --no-stream --format 'table {{{{.Name}}}}\\t{{{{.CPUPerc}}}}\\t{{{{.MemUsage}}}}'")
        if result and result.stdout:
            print(result.stdout.strip())


def command_loop():
    """Main command loop"""
    print("\n[✓] CTF is running!")
    print("[!] Type 'help' for available commands or CTRL+C to exit\n")
    
    while True:
        try:
            user_input = input("ctf> ").strip().lower()
            
            if not user_input:
                continue
            
            parts = user_input.split()
            cmd = parts[0]
            
            if cmd == "list":
                list_players()
            
            elif cmd == "reset":
                if len(parts) < 2:
                    print("[!] Usage: reset <player_id|all>")
                    continue
                
                target = parts[1]
                if target == "all":
                    reset_all_players()
                else:
                    try:
                        pid = int(target)
                        reset_player(pid)
                    except ValueError:
                        print("[!] Invalid player ID. Use a number or 'all'")
            
            elif cmd == "stats":
                show_stats()
            
            elif cmd == "help":
                show_help()
            
            elif cmd in ("exit", "quit"):
                cleanup()
            
            else:
                print(f"[!] Unknown command: {cmd}")
                print("[!] Type 'help' for available commands")
        
        except KeyboardInterrupt:
            cleanup()
        except Exception as e:
            print(f"[!] Error: {e}")


def main():
    """Main entry point"""
    global MAX_PLAYERS
    
    parser = argparse.ArgumentParser(description="CTF Manager for Beginner Linux Privilege Escalation Lab")
    parser.add_argument('--skip-build', action='store_true', help='Skip Docker image build')
    parser.add_argument('--players', type=int, default=MAX_PLAYERS, help=f'Number of players (default: {MAX_PLAYERS})')
    
    args = parser.parse_args()
    
    # Update max players if specified
    
    if args.players:
        MAX_PLAYERS = min(args.players, 50)  # Cap at 50 for safety
    
    # Set up signal handlers
    signal.signal(signal.SIGINT, signal_handler)
    signal.signal(signal.SIGTERM, signal_handler)
    
    # Build image unless skipped
    if not args.skip_build:
        if not build_image():
            sys.exit(1)
    else:
        print("[!] Skipping image build")
    
    # Start containers
    start_all_containers()
    
    # Enter command loop
    command_loop()


if __name__ == "__main__":
    main()