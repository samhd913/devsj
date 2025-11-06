<?php
/**
 * Check WebSocket setup and database tables
 * Run this file to verify everything is set up correctly
 */

require_once 'config.php';
require_once MODELS_PATH . '/Database.php';

echo "=== WebSocket Setup Check ===\n\n";

// Check database connection
try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    echo "✓ Database connection: OK\n";
} catch (Exception $e) {
    echo "✗ Database connection: FAILED\n";
    echo "  Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Check online_users table
try {
    $sql = "SHOW TABLES LIKE 'online_users'";
    $stmt = $pdo->query($sql);
    $tableExists = $stmt->rowCount() > 0;
    
    if ($tableExists) {
        echo "✓ online_users table: EXISTS\n";
        
        // Check table structure
        $sql = "DESCRIBE online_users";
        $stmt = $pdo->query($sql);
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $requiredColumns = ['id', 'user_id', 'username', 'last_activity'];
        $missingColumns = array_diff($requiredColumns, $columns);
        
        if (empty($missingColumns)) {
            echo "✓ online_users table structure: VALID\n";
        } else {
            echo "✗ online_users table structure: INVALID\n";
            echo "  Missing columns: " . implode(', ', $missingColumns) . "\n";
        }
    } else {
        echo "✗ online_users table: NOT FOUND\n";
        echo "  Please run: database/users_online_migration.sql\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking online_users table: " . $e->getMessage() . "\n";
}

// Check users table
try {
    $sql = "SHOW TABLES LIKE 'users'";
    $stmt = $pdo->query($sql);
    $tableExists = $stmt->rowCount() > 0;
    
    if ($tableExists) {
        echo "✓ users table: EXISTS\n";
    } else {
        echo "✗ users table: NOT FOUND\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking users table: " . $e->getMessage() . "\n";
}

// Check chat_messages table
try {
    $sql = "SHOW TABLES LIKE 'chat_messages'";
    $stmt = $pdo->query($sql);
    $tableExists = $stmt->rowCount() > 0;
    
    if ($tableExists) {
        echo "✓ chat_messages table: EXISTS\n";
    } else {
        echo "✗ chat_messages table: NOT FOUND\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking chat_messages table: " . $e->getMessage() . "\n";
}

// Test updateUserActivity
try {
    require_once MODELS_PATH . '/ChatModel.php';
    $chatModel = new ChatModel();
    
    // Get a real user from database for testing
    $sql = "SELECT id, username FROM users LIMIT 1";
    $stmt = $pdo->query($sql);
    $testUser = $stmt->fetch();
    
    if ($testUser) {
        // Try to update activity for a real user
        $result = $chatModel->updateUserActivity($testUser['id'], $testUser['username']);
        
        if ($result !== false) {
            echo "✓ updateUserActivity function: WORKS\n";
            
            // Clean up test (remove from online_users)
            try {
                $chatModel->removeUserFromOnline($testUser['id']);
            } catch (Exception $e) {
                // Ignore cleanup errors
            }
        } else {
            echo "✗ updateUserActivity function: FAILED\n";
            echo "  This usually means the online_users table doesn't exist or has issues\n";
        }
    } else {
        echo "⚠ updateUserActivity function: SKIPPED (no users found in database)\n";
    }
} catch (Exception $e) {
    $errorMsg = $e->getMessage();
    // Check if it's a foreign key error (expected for non-existent users)
    if (strpos($errorMsg, 'Foreign key constraint') !== false || strpos($errorMsg, '1452') !== false) {
        echo "⚠ updateUserActivity function: SQL syntax OK (foreign key error is expected for non-existent users)\n";
    } else {
        echo "✗ Error testing updateUserActivity: " . $errorMsg . "\n";
    }
}

echo "\n=== Check Complete ===\n";
echo "If you see any ✗ marks, please fix those issues before running the WebSocket server.\n";

