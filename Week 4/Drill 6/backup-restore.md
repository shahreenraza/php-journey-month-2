# Backup
mysqldump -u root -p workout > "C:\xampp\htdocs\Javascript & Bootstrap\Week 4\Drill 6\workout_backup.sql"

# Drop
mysql -u root -p -e "DROP DATABASE workout;"

# Restore
mysql -u root -p -e "CREATE DATABASE workout;"
mysql -u root -p workout < "C:\xampp\htdocs\Javascript & Bootstrap\Week 4\Drill 6\workout_backup.sql"

# Verify
mysql -u root -p -e "SELECT COUNT(*) FROM workout.orders;"
# Notes
- XAMPP's root user has no password by default, so press Enter at the prompt.
- Paths with spaces or & must be in quotes.