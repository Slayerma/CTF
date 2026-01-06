#!/usr/bin/env python3
"""
Protocol: Neon Mirror - Docker Orchestrator
Professional CTF Edition with Difficulty Levels
"""

import subprocess
import sys
import os

PROJECT_NAME = "neon-mirror"
CONTAINER_NAME = "neon-mirror-lab"
IMAGE_NAME = "neon-mirror-image"
PORT = 1338

DIFFICULTIES = {
    "easy": {
        "desc": "Blocks only <script> tags",
        "flag": "FLAG{scr1pt_t4g_byp4ss_n00b}"
    },
    "medium": {
        "desc": "Blocks <script> and javascript:",
        "flag": "FLAG{d0m_x55_tr1gg3r_succ3ss}"
    },
    "hard": {
        "desc": "Also blocks parentheses ()",
        "flag": "FLAG{n0_p4r3ns_n0_pr0bl3m}"
    }
}

def run_command(command, capture=True):
    try:
        if capture:
            result = subprocess.run(command, shell=True, check=True,
                                    capture_output=True, text=True)
            if result.stdout.strip():
                print(result.stdout)
        else:
            subprocess.run(command, shell=True, check=True)
        return True
    except subprocess.CalledProcessError as e:
        if capture and e.stderr:
            print(f"Error: {e.stderr}")
        return False

def build():
    print(f"[*] Building {IMAGE_NAME}...")
    return run_command(f"docker build -t {IMAGE_NAME} ./docker")

def start(difficulty="medium"):
    if difficulty not in DIFFICULTIES:
        print(f"[!] Invalid difficulty. Choose: {', '.join(DIFFICULTIES.keys())}")
        return False
    
    config = DIFFICULTIES[difficulty]
    print(f"[*] Starting {CONTAINER_NAME} on port {PORT}...")
    print(f"[*] Difficulty: {difficulty.upper()} - {config['desc']}")
    
    stop()
    
    cmd = (
        f"docker run -d --name {CONTAINER_NAME} "
        f"-e FLAG='{config['flag']}' "
        f"-e DIFFICULTY='{difficulty}' "
        f"-p {PORT}:80 {IMAGE_NAME}"
    )
    
    if run_command(cmd):
        print(f"\n{'='*50}")
        print(f"  NEON MIRROR ACTIVE")
        print(f"  URL: http://localhost:{PORT}")
        print(f"  Difficulty: {difficulty.upper()}")
        print(f"{'='*50}")
        return True
    return False

def stop():
    run_command(f"docker stop {CONTAINER_NAME} 2>/dev/null", capture=False)
    run_command(f"docker rm {CONTAINER_NAME} 2>/dev/null", capture=False)
    return True

def status():
    return run_command(f"docker ps -a --filter name={CONTAINER_NAME}")

def show_help():
    print("""
Protocol: Neon Mirror - XSS Training Lab
=========================================

Usage: python manager.py <command> [options]

Commands:
  build              Build the Docker image
  start [difficulty] Start the lab (easy/medium/hard)
  stop               Stop and remove the container
  status             Show container status

Difficulty Levels:
  easy   - Blocks only <script> tags
  medium - Blocks <script> and javascript: (default)
  hard   - Also blocks parentheses ()

Examples:
  python manager.py build
  python manager.py start medium
  python manager.py stop
    """)

if __name__ == "__main__":
    commands = {
        "build": lambda: build(),
        "start": lambda: start(sys.argv[2] if len(sys.argv) > 2 else "medium"),
        "stop": lambda: stop(),
        "status": lambda: status(),
        "help": lambda: show_help()
    }
    
    if len(sys.argv) < 2 or sys.argv[1] not in commands:
        show_help()
        sys.exit(1)
    
    commands[sys.argv[1]]()