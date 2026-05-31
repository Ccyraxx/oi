@echo off

sfc /scannow
dism online /cleanup-image / restorehealth
chkdsk /f
ipconfig /flushdns

del /q/f/s %temp%*
del /q/f/s temp*

echo completo!!
pause