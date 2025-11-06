@echo off
echo Starting WebSocket Server...
echo.
cd /d %~dp0
php websocket_server.php
pause

