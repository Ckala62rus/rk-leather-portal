@echo off
setlocal
echo Building Laravel image with DOCKER_BUILDKIT=0 ...
set DOCKER_BUILDKIT=0
docker-compose build laravel
endlocal
