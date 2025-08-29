# PHP Test API Integration

This project connects to the test API (`https://test.icorp.uz/private/interview.php`) and handles callback data.

## Files

- **code.php**  
  - Main script  
  - Sends `msg` and your callback `uri` to the test API  
  - Gets `part1` from the API  
  - Reads `part2` from local file (`part2.txt`)  
  - Combines `part1 + part2` into `code`  
  - Sends `code` back to the test API  

- **api.php**  
  - Callback endpoint  
  - Receives `POST` request with `part2` from the test API  
  - Saves `part2` into `part2.txt`

---

## How to Use

1. Set your callback URL in **code.php**:

   ```php
   $callbackUrl = "https://your-domain.com/api.php";

2. Run code.php with a message:

    ```php
    https://your-domain.com/code.php?message=HelloWorld
    ```