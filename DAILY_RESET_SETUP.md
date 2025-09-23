# Daily Reset System Setup Guide

## Overview
This system automatically resets all financial transactions daily at 11:59 PM and saves them to a "Transaction History" table. The dashboard will display both current day totals and historical transaction data.

## Features
- **Daily Reset**: Automatically saves transaction totals at 11:59 PM
- **Transaction History**: Maintains a complete record of daily financial summaries
- **Dashboard Integration**: Shows current totals and historical data
- **Branch Separation**: Properly tracks Citandui and Raya Langsep branches
- **Automatic Calculation**: Penerimaan adds to totals, Pengeluaran subtracts from totals

## Database Setup

### 1. Create Transaction History Table
Run this SQL command in phpMyAdmin:

```sql
CREATE TABLE IF NOT EXISTS `transaction_history` (
  `history_id` INT NOT NULL AUTO_INCREMENT,
  `transaction_date` DATE NOT NULL,
  `total_penerimaan` DECIMAL(15,2) DEFAULT 0,
  `total_pengeluaran` DECIMAL(15,2) DEFAULT 0,
  `total_penerimaan_citandui` DECIMAL(15,2) DEFAULT 0,
  `total_pengeluaran_citandui` DECIMAL(15,2) DEFAULT 0,
  `total_penerimaan_raya_langsep` DECIMAL(15,2) DEFAULT 0,
  `total_pengeluaran_raya_langsep` DECIMAL(15,2) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`history_id`),
  UNIQUE KEY `unique_date` (`transaction_date`)
) ENGINE = InnoDB;
```

## File Structure
The following files have been created/modified:

- `db/struktur.sql` - Database schema (updated)
- `application/models/Transaction_history_model.php` - New model for transaction history
- `application/modules/dashboard/controllers/Dashboard_set.php` - Updated dashboard controller
- `application/modules/dashboard/views/dashboard.php` - Updated dashboard view
- `application/controllers/Daily_reset.php` - Daily reset controller
- `cron_daily_reset.php` - Standalone cron job script
- `daily_reset.bat` - Windows batch file for Task Scheduler

## Setup Instructions

### Option 1: Windows Task Scheduler (Recommended for Windows)

1. **Open Task Scheduler**
   - Press `Win + R`, type `taskschd.msc`, press Enter

2. **Create Basic Task**
   - Click "Create Basic Task" in the right panel
   - Name: "Daily Financial Reset"
   - Description: "Resets financial transactions daily at 11:59 PM"

3. **Set Trigger**
   - Trigger: Daily
   - Start: Today
   - Time: 23:59 (11:59 PM)
   - Recur every: 1 days

4. **Set Action**
   - Action: Start a program
   - Program/script: `C:\xampp\htdocs\spp-app\daily_reset.bat`
   - Start in: `C:\xampp\htdocs\spp-app`

5. **Finish Setup**
   - Review settings and click Finish

### Option 2: Manual Execution

You can manually trigger the daily reset by visiting:
```
http://localhost/spp-app/daily_reset/manual
```

**Note**: You must be logged in as an administrator to use this method.

### Option 3: Cron Job (Linux/Unix)

If you're on Linux/Unix, add this line to your crontab:
```bash
59 23 * * * /usr/bin/php /path/to/your/spp-app/cron_daily_reset.php
```

## How It Works

### Daily Reset Process
1. **11:59 PM Daily**: The system automatically runs
2. **Data Collection**: Gathers current day's transaction totals for both branches
3. **History Save**: Saves totals to `transaction_history` table
4. **Optional Reset**: Can optionally reset all transactions to zero (currently disabled)

### Dashboard Display
- **Current Day**: Shows real-time totals for today's transactions
- **Transaction History**: Displays a table with the last 5 days of financial summaries
- **Dynamic Updates**: All data updates automatically based on new transactions

### Transaction Flow
- **Penerimaan (Receipts)**: Adds to branch totals and overall totals
- **Pengeluaran (Expenses)**: Subtracts from branch totals and overall totals
- **Branch Separation**: Citandui and Raya Langsep are tracked separately
- **Real-time Calculation**: Dashboard shows current balances and totals

## Configuration Options

### Enable Transaction Reset
If you want to completely reset transactions to zero after saving history, uncomment these lines in `cron_daily_reset.php`:

```php
// Reset all transactions to zero
$CI->db->query("UPDATE debit SET debit_value = 0");
$CI->db->query("UPDATE kredit SET kredit_value = 0");
```

### History Display Limit
Change the number of days shown in the dashboard by modifying this line in `Dashboard_set.php`:

```php
$data['transaction_history'] = $this->Transaction_history_model->get_history(5); // Change 5 to desired number
```

## Testing

### Test the System
1. **Add some transactions** in Penerimaan and Pengeluaran
2. **Check dashboard** to see current totals
3. **Run manual reset** by visiting `/daily_reset/manual`
4. **Verify history** appears in the Transaction History table
5. **Check dashboard** to see if totals are updated

### Monitor Logs
- Check `daily_reset.log` for execution logs
- Monitor Windows Event Viewer for Task Scheduler events
- Check browser console for any JavaScript errors

## Troubleshooting

### Common Issues

1. **Task Scheduler Not Running**
   - Check if the batch file path is correct
   - Verify PHP path in the batch file
   - Check Windows Event Viewer for errors

2. **Database Errors**
   - Ensure the `transaction_history` table exists
   - Check database permissions
   - Verify model files are in correct locations

3. **Dashboard Not Showing History**
   - Check if `Transaction_history_model` is loaded
   - Verify the view file includes the history table
   - Check browser console for errors

### Debug Mode
Enable debug output by adding this to your CodeIgniter config:
```php
$config['log_threshold'] = 4;
```

## Support
If you encounter issues:
1. Check the error logs in `application/logs/`
2. Verify all files are in the correct locations
3. Ensure database table exists and has correct structure
4. Test the manual reset function first

## Security Notes
- The daily reset controller includes authentication checks
- Only administrators can manually trigger resets
- Cron job script includes basic security validation
- All database operations use CodeIgniter's query builder for safety
