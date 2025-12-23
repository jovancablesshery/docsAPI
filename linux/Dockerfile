FROM python:3.13-slim

RUN apt-get update && apt-get install -y \
    openssh-server rsync make git\
    && mkdir -p /var/run/sshd \
    && rm -rf /var/lib/apt/lists/*

RUN pip install sphinx sphinx-rtd-theme    

RUN useradd -ms /bin/bash jenkins_ssh \
 && mkdir -p /home/jenkins_ssh/.ssh \
 && chmod 700 /home/jenkins_ssh/.ssh

COPY ./linux/keys/id_rsa.pub /home/jenkins_ssh/.ssh/authorized_keys
RUN chmod 600 /home/jenkins_ssh/.ssh/authorized_keys \
    && chown -R jenkins_ssh:jenkins_ssh /home/jenkins_ssh/.ssh

RUN sed -i 's/^#PasswordAuthentication yes/PasswordAuthentication no/' /etc/ssh/sshd_config \
    && sed -i 's/^PasswordAuthentication yes/PasswordAuthentication no/' /etc/ssh/sshd_config \
    && echo "PermitRootLogin prohibit-password" >> /etc/ssh/sshd_config \
    && echo "PubkeyAuthentication yes" >> /etc/ssh/sshd_config

RUN mkdir -p /docs/source/api && chown -R jenkins_ssh:jenkins_ssh /docs/source/api

WORKDIR /docs
COPY linux/sphinx/ /docs
COPY linux/requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

EXPOSE 22 8050

CMD service ssh start && python3 -m http.server 8050 --directory /docs/build/html



