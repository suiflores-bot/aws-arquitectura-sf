#!/bin/bash
set -euo pipefail
# Reemplazar estos valores solo en la consola AWS, nunca en GitHub.
REPO_URL='https://github.com/TU-USUARIO/aws-arquitectura-sf.git'
INITIALS='SF'
DB_HOST='ENDPOINT_RDS'
DB_USER='admin'
DB_PASSWORD='TU_CONTRASENA_RDS'
STATIC_URL='https://s3-sf-static-081226.s3.us-east-1.amazonaws.com/static'

dnf install -y httpd git php8.3 php8.3-fpm php8.3-mysqlnd
mkdir -p /opt/cloud-sf /etc/cloud-sf
chmod 750 /etc/cloud-sf
chown root:apache /etc/cloud-sf
git clone --depth 1 "$REPO_URL" /opt/cloud-sf/repo
install -m 644 /opt/cloud-sf/repo/app/*.php /var/www/html/
curl --fail --silent --show-error --retry 5 'https://truststore.pki.rds.amazonaws.com/global/global-bundle.pem' -o /etc/cloud-sf/rds-ca.pem
chmod 644 /etc/cloud-sf/rds-ca.pem
TOKEN=$(curl -fsS --retry 5 -X PUT 'http://169.254.169.254/latest/api/token' -H 'X-aws-ec2-metadata-token-ttl-seconds: 60')
INSTANCE_ID=$(curl -fsS -H "X-aws-ec2-metadata-token: $TOKEN" http://169.254.169.254/latest/meta-data/instance-id)
AZ=$(curl -fsS -H "X-aws-ec2-metadata-token: $TOKEN" http://169.254.169.254/latest/meta-data/placement/availability-zone)
export INITIALS DB_HOST DB_USER DB_PASSWORD STATIC_URL INSTANCE_ID AZ
umask 027
python3 - <<'PY'
import json, os
keys = ['initials','db_host','db_user','db_password','static_url','instance_id','az']
with open('/etc/cloud-sf/config.json','w') as f:
    json.dump({k: os.environ[k.upper()] for k in keys}, f)
PY
chown root:apache /etc/cloud-sf/config.json
chmod 640 /etc/cloud-sf/config.json
unset DB_PASSWORD
systemctl enable --now php-fpm httpd
systemctl restart php-fpm httpd
curl -fsS http://localhost/health.php
