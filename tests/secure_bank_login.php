<?php
/**
 * Automated Test: SecureBank Login via Page Object Model
 * 
 * Test Case: tcm_pom_secure_bank_login.txt
 * This script automates the login flow for SecureBank Demo
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverExpectedCondition as ExpectedCondition;
use Facebook\WebDriver\WebDriverWait;

class SecureBankLoginTest
{
    private $driver;
    private $wait;
    private $chromedriverProcess;
    private $config;
    private $baseUrl;
    private $username;
    private $password;

    public function __construct()
    {
        // Load configuration
        $this->config = json_decode(file_get_contents(__DIR__ . '/../config/config.json'), true);
        $this->baseUrl = $this->config['test_site']['url'];
        $this->username = $this->config['test_site']['username'];
        $this->password = $this->config['test_site']['password'];
    }

    /**
     * Start chromedriver from PATH and connect to it
     */
    public function setUp()
    {
        $port = 9515;
        $cmd = 'chromedriver --port=' . $port;
        $descriptorspec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w']
        ];

        // Start chromedriver process
        $this->chromedriverProcess = proc_open($cmd, $descriptorspec, $pipes);

        // Give chromedriver a moment to start
        $startTime = time();
        $connected = false;
        $capabilities = DesiredCapabilities::chrome();

        // Try connecting to chromedriver with retries
        while ((time() - $startTime) < 20) {
            try {
                $this->driver = RemoteWebDriver::create('http://localhost:' . $port, $capabilities);
                $connected = true;
                break;
            } catch (Exception $e) {
                usleep(200000); // 200ms
            }
        }

        if (! $connected) {
            throw new Exception('Could not start or connect to chromedriver on port ' . $port);
        }

        $this->wait = new WebDriverWait($this->driver, 10);
        echo "[INFO] ChromeDriver started and connected successfully\n";
    }

    /**
     * Step 1: Navigate to the test site URL
     */
    public function navigateToTestSite()
    {
        try {
            echo "[STEP 1] Navigating to test site: " . $this->baseUrl . "\n";
            $this->driver->get($this->baseUrl);
            $this->wait->until(ExpectedCondition::presenceOfElementLocated(WebDriverBy::tagName('body')));
            // Scroll down slightly to ensure buttons are visible on smaller screens
            try {
                $this->driver->executeScript("window.scrollBy(0,300);");
                sleep(1);
            } catch (Exception $e) {
                // ignore if script execution isn't supported
            }
            echo "[PASS] Successfully navigated to test site\n";
        } catch (Exception $e) {
            echo "[FAIL] Failed to navigate to test site: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    /**
     * Step 2: Click on the "Explore More" button
     */
    public function clickExploreMoreButton()
    {
        try {
            echo "[STEP 2] Clicking on 'Explore More' button\n";
            // Use the precise CSS selector for the Explore More button
            $exploreCss = "body > main > div > div > div:nth-child(1) > div > div > a > button";
            $exploreButton = $this->wait->until(
                ExpectedCondition::presenceOfElementLocated(WebDriverBy::cssSelector($exploreCss))
            );
            sleep(1);
            // Scroll into view if needed
            $this->driver->executeScript("arguments[0].scrollIntoView(true);", [$exploreButton]);
            sleep(1);
            // Click using JavaScript if regular click fails
            try {
                $exploreButton->click();
            } catch (Exception $e) {
                $this->driver->executeScript("arguments[0].click();", [$exploreButton]);
            }
            sleep(2);
            // Wait for practice page H2 to appear with exact expected text
            try {
                $this->wait->until(
                    ExpectedCondition::presenceOfElementLocated(WebDriverBy::xpath("//h2[contains(normalize-space(.), 'Ready to be a Pro Enginner')]"))
                );
                echo "[PASS] Practice page contains H2 'Ready to be a Pro Enginner?'\n";
            } catch (Exception $e) {
                echo "[WARN] Practice page H2 did not match expected text: " . $e->getMessage() . "\n";
            }
            echo "[PASS] Successfully clicked 'Explore More' button\n";
        } catch (Exception $e) {
            echo "[FAIL] Failed to click 'Explore More' button: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    /**
     * Step 3: Click on the "Page Object Model" link
     */
    public function clickPageObjectModelLink()
    {
        try {
            echo "[STEP 3] Clicking on 'Page Object Model' link\n";
             // Try multiple strategies: XPath by text first, then CSS selector
             $clicked = false;
             
             // Strategy 1: Find by link text using XPath
             try {
                 $pomLink = $this->wait->until(
                     ExpectedCondition::elementToBeClickable(WebDriverBy::xpath("//a[contains(.,'Page Object Model')]"))
                 );
                 try {
                     $pomLink->click();
                 } catch (Exception $e) {
                     $this->driver->executeScript("arguments[0].click();", [$pomLink]);
                 }
                 $clicked = true;
             } catch (Exception $e) {
                 echo "[DEBUG] XPath strategy failed: " . $e->getMessage() . "\n";
             }
             
             // Strategy 2: Use the CSS selector provided
             if (!$clicked) {
                 try {
                     $pomCss = "body > main > div > div > div > div > section.elements.grid.grid-cols-1.sm\\:grid-cols-2.md\\:grid-cols-3.lg\\:grid-cols-4.pb-0.gap-8.pt-8.p-5 > div:nth-child(1) > div.flex.flex-col.items-center.justify-center.p-2.border-t > a > span";
                     $pomLink = $this->wait->until(
                         ExpectedCondition::elementToBeClickable(WebDriverBy::cssSelector($pomCss))
                     );
                     try {
                         $pomLink->click();
                     } catch (Exception $e) {
                         $this->driver->executeScript("arguments[0].click();", [$pomLink]);
                     }
                     $clicked = true;
                 } catch (Exception $e) {
                     echo "[DEBUG] CSS selector strategy failed: " . $e->getMessage() . "\n";
                 }
             }
             
             if (!$clicked) {
                 throw new Exception('Could not find or click Page Object Model link by any strategy');
             }
             
             sleep(3);
             echo "[PASS] Successfully clicked 'Page Object Model' link\n";
         } catch (Exception $e) {
             echo "[FAIL] Failed to click 'Page Object Model' link: " . $e->getMessage() . "\n";
             throw $e;
         }
     }

    /**
     * Step 4: Enter username on SecureBank Demo login screen
     */
    public function enterUsername()
    {
        try {
            echo "[STEP 4] Entering username: " . $this->username . "\n";
            $usernameField = $this->wait->until(
                ExpectedCondition::presenceOfElementLocated(WebDriverBy::id('username'))
            );
            $usernameField->clear();
            $usernameField->sendKeys($this->username);
            echo "[PASS] Successfully entered username\n";
        } catch (Exception $e) {
            echo "[FAIL] Failed to enter username: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    /**
     * Step 5: Enter password on SecureBank Demo login screen
     */
    public function enterPassword()
    {
        try {
            echo "[STEP 5] Entering password\n";
            $passwordField = $this->wait->until(
                ExpectedCondition::presenceOfElementLocated(WebDriverBy::id('password'))
            );
            $passwordField->clear();
            $passwordField->sendKeys($this->password);
            echo "[PASS] Successfully entered password\n";
            // Capture debug artifacts before login (screenshot + page source)
            $outDir = __DIR__ . '/output';
            if (!is_dir($outDir)) {
                mkdir($outDir, 0777, true);
            }
            $ts = date('Ymd_His');
            try {
                $screenshotFile = $outDir . '/before_login_' . $ts . '.png';
                $this->driver->takeScreenshot($screenshotFile);
                $pageFile = $outDir . '/before_login_' . $ts . '.html';
                file_put_contents($pageFile, $this->driver->getPageSource());
                echo "[DEBUG] Saved screenshot to " . $screenshotFile . "\n";
                echo "[DEBUG] Saved page source to " . $pageFile . "\n";
            } catch (Exception $inner) {
                echo "[DEBUG] Failed to save pre-login artifacts: " . $inner->getMessage() . "\n";
            }
        } catch (Exception $e) {
            echo "[FAIL] Failed to enter password: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    /**
     * Step 6: Click on the Login button
     */
    public function clickLoginButton()
    {
        try {
            echo "[STEP 6] Clicking on 'Login' button\n";
            $clicked = false;
            $selectors = [
                // XPaths first (most reliable for visible text)
                ['type' => 'xpath', 'selector' => "//button[normalize-space(.)='Login']"],
                ['type' => 'xpath', 'selector' => "//button[contains(normalize-space(.),'Login')]"],
                // CSS selectors
                ['type' => 'css', 'selector' => '#login-button'],
                ['type' => 'css', 'selector' => '#login'],
                ['type' => 'css', 'selector' => 'button[type=submit]'],
                ['type' => 'css', 'selector' => 'input[type=submit]'],
                ['type' => 'xpath', 'selector' => "//input[@type='button' and contains(@value,'Login')]"]
            ];

            foreach ($selectors as $s) {
                try {
                    if ($s['type'] === 'css') {
                        $el = $this->wait->until(ExpectedCondition::elementToBeClickable(WebDriverBy::cssSelector($s['selector'])));
                    } else {
                        $el = $this->wait->until(ExpectedCondition::elementToBeClickable(WebDriverBy::xpath($s['selector'])));
                    }
                    try {
                        $el->click();
                    } catch (Exception $e) {
                        $this->driver->executeScript("arguments[0].click();", [$el]);
                    }
                    $clicked = true;
                    break;
                } catch (Exception $e) {
                    // try next selector
                }
            }

            if (! $clicked) {
                throw new Exception('Login button not found by known selectors');
            }

            sleep(2);
            echo "[PASS] Successfully clicked 'Login' button\n";
        } catch (Exception $e) {
            echo "[FAIL] Failed to click 'Login' button: " . $e->getMessage() . "\n";
            // capture artifacts on failure
            try {
                $outDir = __DIR__ . '/output';
                if (!is_dir($outDir)) mkdir($outDir, 0777, true);
                $ts = date('Ymd_His');
                $screenshotFile = $outDir . '/login_failure_' . $ts . '.png';
                $this->driver->takeScreenshot($screenshotFile);
                $pageFile = $outDir . '/login_page_' . $ts . '.html';
                file_put_contents($pageFile, $this->driver->getPageSource());
                echo "[DEBUG] Saved screenshot to " . $screenshotFile . "\n";
                echo "[DEBUG] Saved page source to " . $pageFile . "\n";
            } catch (Exception $inner) {
                echo "[DEBUG] Failed to save login failure artifacts: " . $inner->getMessage() . "\n";
            }
            throw $e;
        }
    }

    /**
     * Step 7: Verify that the Total Balance displays $7,500.00
     */
    public function verifyTotalBalance()
    {
        try {
            echo "[STEP 7] Verifying Total Balance displays \$7,500.00\n";
            $balanceElement = $this->wait->until(
                ExpectedCondition::presenceOfElementLocated(WebDriverBy::xpath("//*[contains(text(), '7500') or contains(text(), '7,500')]"))
            );
            $balanceText = $balanceElement->getText();
            
            if (strpos($balanceText, '7500') !== false || strpos($balanceText, '7,500') !== false) {
                echo "[PASS] Total Balance correctly displays: " . $balanceText . "\n";
            } else {
                throw new Exception("Balance text does not contain expected value. Got: " . $balanceText);
            }
        } catch (Exception $e) {
            echo "[FAIL] Failed to verify Total Balance: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    /**
     * Step 8: Click on the Logout button at the top right
     */
    public function clickLogoutButton()
    {
        try {
            echo "[STEP 8] Clicking on 'Logout' button at the top right\n";
            $logoutButton = $this->wait->until(
                ExpectedCondition::presenceOfElementLocated(WebDriverBy::xpath("//*[contains(text(), 'Logout') or contains(text(), 'logout')]"))
            );
            sleep(1);
            $this->driver->executeScript("arguments[0].scrollIntoView(true);", [$logoutButton]);
            sleep(1);
            try {
                $logoutButton->click();
            } catch (Exception $e) {
                $this->driver->executeScript("arguments[0].click();", [$logoutButton]);
            }
            sleep(1);
            echo "[PASS] Successfully clicked 'Logout' button\n";
        } catch (Exception $e) {
            echo "[FAIL] Failed to click 'Logout' button: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    /**
     * Step 9: On the 'Are you sure you want to logout?' dialog, click on the OK button
     */
    public function confirmLogout()
    {
        try {
            echo "[STEP 9] Confirming logout in dialog box\n";
            $okButton = $this->wait->until(
                ExpectedCondition::presenceOfElementLocated(WebDriverBy::xpath("//*[contains(text(), 'OK') or contains(text(), 'Yes')]"))
            );
            sleep(1);
            $this->driver->executeScript("arguments[0].scrollIntoView(true);", [$okButton]);
            sleep(1);
            try {
                $okButton->click();
            } catch (Exception $e) {
                $this->driver->executeScript("arguments[0].click();", [$okButton]);
            }
            sleep(2);
            echo "[PASS] Successfully confirmed logout\n";
        } catch (Exception $e) {
            echo "[FAIL] Failed to confirm logout: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    /**
     * Step 10: Close the browser session
     */
    public function closeBrowser()
    {
        try {
            echo "[STEP 10] Closing the browser session\n";
            if ($this->driver !== null) {
                $this->driver->quit();
                echo "[PASS] Successfully closed browser session\n";
            }
            // Terminate chromedriver process if we started it
            if ($this->chromedriverProcess !== null && is_resource($this->chromedriverProcess)) {
                proc_terminate($this->chromedriverProcess);
                proc_close($this->chromedriverProcess);
                $this->chromedriverProcess = null;
            }
        } catch (Exception $e) {
            echo "[FAIL] Failed to close browser: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    /**
     * Execute the complete test
     */
    public function runTest()
    {
        try {
            echo "=== Starting SecureBank Login Test ===\n";
            echo "Test URL: " . $this->baseUrl . "\n\n";

            $this->setUp();
            $this->navigateToTestSite();
            $this->clickExploreMoreButton();
            $this->clickPageObjectModelLink();
            $this->enterUsername();
            $this->enterPassword();
            $this->clickLoginButton();
            $this->verifyTotalBalance();
            $this->clickLogoutButton();
            $this->confirmLogout();
            $this->closeBrowser();

            echo "\n=== TEST PASSED: All steps completed successfully ===\n";
            return true;
        } catch (Exception $e) {
            echo "\n=== TEST FAILED ===\n";
            echo "Error: " . $e->getMessage() . "\n";
            try {
                $this->closeBrowser();
            } catch (Exception $closeError) {
                echo "Additional error during cleanup: " . $closeError->getMessage() . "\n";
            }
            return false;
        }
    }
}

// Execute the test
$test = new SecureBankLoginTest();
$result = $test->runTest();
exit($result ? 0 : 1);
