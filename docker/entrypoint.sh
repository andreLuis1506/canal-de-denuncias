#!/bin/sh
# Entrypoint do container "app".
#
# Roda ANTES do processo principal (Apache) toda vez que o container sobe:
#   1. instala as dependências do composer.lock (se já estiverem instaladas, nada acontece);
#   2. aplica as migrations pendentes (se não houver nenhuma, o Phinx não faz nada);
#   3. entrega o controle para o entrypoint original da imagem oficial do PHP.

# -e: aborta se qualquer comando falhar (migration com erro => o container NÃO sobe).
# -u: aborta se usar variável não definida (pega erro de digitação no script).
set -eu

# "install" (e não "update"): instala EXATAMENTE as versões travadas no
# composer.lock. Rodar sempre cobre dois casos:
#   - clone novo, sem a pasta vendor/;
#   - alguém adicionou uma dependência e você deu "git pull" (lock mudou).
echo "[entrypoint] Instalando dependências do Composer..."
composer install --no-interaction --no-progress --prefer-dist

echo "[entrypoint] Aplicando migrations pendentes..."
vendor/bin/phinx migrate --no-interaction

# "exec" SUBSTITUI este shell pelo Apache, em vez de criar um processo filho.
# Assim o Apache vira o PID 1 e recebe direto os sinais do Docker
# (SIGTERM no "docker compose stop"), desligando de forma limpa.
# "$@" são os argumentos do CMD (por padrão: apache2-foreground).
exec docker-php-entrypoint "$@"
