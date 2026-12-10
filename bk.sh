#!/bin/bash

BACKUP_DIR="/home/sistemaproec/bk"
WEK=$(date +"%a")
LOG="$BACKUP_DIR/$WEK.txt"
DUMP="$BACKUP_DIR/dump.sql"
TAR="$BACKUP_DIR/$WEK.tar.gz"

echo "Inicio do backup" > "$LOG"
echo "=====================" >> "$LOG"

NOW=$(date)
echo "DtH DUMP start: $NOW" >> "$LOG"

mysqldump -u sistemaproec -p0FkTq59UjOH7eoq unespar_sistema --routines > "$DUMP"

NOW=$(date)
echo "DtH DUMP end  : $NOW" >> "$LOG"
echo "=====================" >> "$LOG"

NOW=$(date)
echo "DtH TAR start : $NOW" >> "$LOG"

tar -czf "$TAR" -C "$BACKUP_DIR" dump.sql

NOW=$(date)
echo "DtH TAR end   : $NOW" >> "$LOG"
echo "=====================" >> "$LOG"

rm -f "$DUMP"

NOW=$(date)
echo "DtH end: $NOW" >> "$LOG"




