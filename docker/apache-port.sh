#!/bin/bash
# Railway menyuntikkan environment variable $PORT secara dinamis.
# Apache default-nya selalu dengar di port 80, jadi kita arahkan ulang.
set -e
: "${PORT:=80}"
sed -i "s/80/${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf
