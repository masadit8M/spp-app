<?php
/**
 * Daily Reset Cron Job Script
 * 
 * This script should be run daily at 11:59 PM to:
 * 1. Save current day's transaction totals to history
 * 2. Optionally reset all transactions to zero
 * 
 * To set up the cron job, add this line to your crontab:
 * 59 23 * * * /usr/bin/php /path/to/your/spp-app/cron_daily_reset.php
 * 
 * Or for Windows Task Scheduler, create a batch file that calls this script
 */

// Set the path to your CodeIgniter application
$ci_path = __DIR__ . '/application/';

// Load CodeIgniter bootstrap
require_once $ci_path . 'config/config.php';
require_once $ci_path . 'config/database.php';
require_once $ci_path . 'core/CodeIgniter.php';

// Initialize database connection
$CI =& get_instance();
$CI->load->database();

// Load required models
$CI->load->model('kredit/Kredit_model');
$CI->load->model('debit/Debit_model');
$CI->load->model('Transaction_history_model');

// Get current date
$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));

echo "Starting daily reset process for: " . $today . "\n";
echo "==========================================\n";

try {
    // Get current totals for all branches
    $debit_langsep = $CI->Debit_model->total_by_branch('Cabang Raya Langsep');
    $debit_citandui = $CI->Debit_model->total_by_branch('Cabang Citandui');
    $kredit_langsep = $CI->Kredit_model->total_by_branch('Cabang Raya Langsep');
    $kredit_citandui = $CI->Kredit_model->total_by_branch('Cabang Citandui');
    
    echo "Current totals retrieved:\n";
    echo "- Penerimaan Raya Langsep: Rp. " . number_format($debit_langsep, 0, ',', '.') . "\n";
    echo "- Penerimaan Citandui: Rp. " . number_format($debit_citandui, 0, ',', '.') . "\n";
    echo "- Pengeluaran Raya Langsep: Rp. " . number_format($kredit_langsep, 0, ',', '.') . "\n";
    echo "- Pengeluaran Citandui: Rp. " . number_format($kredit_citandui, 0, ',', '.') . "\n";
    
    // Calculate totals
    $total_penerimaan = $debit_langsep + $debit_citandui;
    $total_pengeluaran = $kredit_langsep + $kredit_citandui;
    
    echo "\nCalculated totals:\n";
    echo "- Total Penerimaan: Rp. " . number_format($total_penerimaan, 0, ',', '.') . "\n";
    echo "- Total Pengeluaran: Rp. " . number_format($total_pengeluaran, 0, ',', '.') . "\n";
    
    // Save to transaction history
    $history_data = array(
        'total_penerimaan' => $total_penerimaan,
        'total_pengeluaran' => $total_pengeluaran,
        'total_penerimaan_citandui' => $debit_citandui,
        'total_pengeluaran_citandui' => $kredit_citandui,
        'total_penerimaan_raya_langsep' => $debit_langsep,
        'total_pengeluaran_raya_langsep' => $kredit_langsep
    );
    
    $result = $CI->Transaction_history_model->save_daily_summary($today, $history_data);
    
    if ($result) {
        echo "\n✓ Transaction history saved successfully!\n";
        
        // Optional: Reset all transactions to zero
        // Uncomment the following lines if you want to clear all transactions after saving history
        
        /*
        echo "Resetting all transactions to zero...\n";
        $CI->db->query("UPDATE debit SET debit_value = 0");
        $CI->db->query("UPDATE kredit SET kredit_value = 0");
        echo "✓ All transactions reset to zero!\n";
        */
        
        echo "\nDaily reset completed successfully!\n";
        echo "Date: " . $today . "\n";
        echo "Time: " . date('H:i:s') . "\n";
        
    } else {
        echo "\n✗ Failed to save transaction history!\n";
        exit(1);
    }
    
} catch (Exception $e) {
    echo "\n✗ Error during daily reset: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}

echo "\n==========================================\n";
echo "Daily reset process completed.\n";
exit(0);
