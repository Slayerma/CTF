# ================================
# Beginner Linux Privesc CTF
# Ubuntu 20.04 Base
# ================================
FROM ubuntu:20.04

# Prevent interactive prompts
ENV DEBIAN_FRONTEND=noninteractive

# ================================
# Install Required Packages
# ================================
RUN apt-get update && apt-get install -y \
    openssh-server \
    sudo \
    python3 \
    cron \
    curl \
    vim \
    net-tools \
    iproute2 \
    procps \
    && rm -rf /var/lib/apt/lists/*

# ================================
# SSH Configuration
# ================================
RUN mkdir /var/run/sshd && \
    sed -i 's/#PasswordAuthentication yes/PasswordAuthentication yes/' /etc/ssh/sshd_config && \
    sed -i 's/PermitRootLogin prohibit-password/PermitRootLogin no/' /etc/ssh/sshd_config

# ================================
# Create Player User
# ================================
RUN useradd -m -s /bin/bash player && \
    echo "player:player123" | chpasswd

# ================================
# Create Flags
# ================================
RUN echo "FLAG{user_access_confirmed}" > /home/player/user.txt && \
    chown player:player /home/player/user.txt && \
    chmod 644 /home/player/user.txt

RUN echo "FLAG{root_access_achieved}" > /root/root.txt && \
    chmod 600 /root/root.txt

# ================================
# Path 1: Sudo Misconfiguration
# ================================
RUN echo "player ALL=(root) NOPASSWD: /usr/bin/python3" > /etc/sudoers.d/player && \
    chmod 440 /etc/sudoers.d/player

# ================================
# Path 2: Writable Cron Script
# ================================
RUN echo '#!/bin/bash' > /tmp/backup.sh && \
    echo 'echo "Running backup..." >> /var/log/backup.log' >> /tmp/backup.sh && \
    chmod 777 /tmp/backup.sh

# Create cron job (runs every minute)
RUN echo '* * * * * root /bin/bash /tmp/backup.sh' > /etc/cron.d/backup && \
    chmod 644 /etc/cron.d/backup && \
    echo '' >> /etc/cron.d/backup

# ================================
# Optional: Pre-download linPEAS
# ================================


# Create a hint file
RUN echo "Tip: Try running 'sudo -l' to see what you can execute as root." > /home/player/hint.txt && \
    echo "Tip: Check for unusual cron jobs or writable scripts." >> /home/player/hint.txt && \
    chown player:player /home/player/hint.txt

# ================================
# Expose SSH Port
# ================================
EXPOSE 22

# ================================
# Startup Script
# ================================
RUN echo '#!/bin/bash' > /start.sh && \
    echo 'service cron start' >> /start.sh && \
    echo '/usr/sbin/sshd -D' >> /start.sh && \
    chmod +x /start.sh

CMD ["/start.sh"]