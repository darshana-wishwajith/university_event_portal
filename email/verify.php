<?php
    class CheckEmailWorkability {

        public function check($email) {
            // Get the domain part of the email address
            $domain = substr(strrchr($email, '@'), 1);
    
            // Check if the domain has MX records
            if (checkdnsrr($domain, 'MX')) {
                $mx_records = [];
    
                // Get the MX records for the domain
                if (getmxrr($domain, $mx_records) && !empty($mx_records)) {
                    foreach ($mx_records as $mx_host) {
                        // Try to connect to the mail server
                        $connect = @fsockopen($mx_host, 25, $errno, $errstr, 10);
    
                        if ($connect) {
                            $from = "verifier@$domain";
    
                            // Send SMTP commands to verify the email address
                            $this->sendCommand($connect, "HELO $domain");
                            $this->sendCommand($connect, "MAIL FROM: <$from>");
                            $response = $this->sendCommand($connect, "RCPT TO: <$email>");
                            fclose($connect);
    
                            // Check if the server response indicates the email is valid
                            if (strpos($response, '250') !== false) {
                                return "working";
                            }
                        } else {
                            // Debugging information
                            //echo "Error: $errstr ($errno)\n";
                            return "not working";
                        }
                    }
    
                    return "not working";
                } else {
                    return "not working";
                }
            } else {
                return "not working";
            }
        }
    
        private function sendCommand($connect, $command) {
            fwrite($connect, $command . "\r\n");
            return fgets($connect, 1024);
        }
    }
?>