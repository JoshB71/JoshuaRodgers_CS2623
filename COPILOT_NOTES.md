# CS2623 Week 1 — COPILOT_NOTES.md

## Accepted

**1. HTML5 Page Structure**

The HTML5 structure with the DOCTYPE, head, body, and viewport information was a good approach because it follows current web standards and makes the webpage easier to maintain.

**2. PHP For Loop**

Using a PHP `for` loop to generate the seven rows of the weekly planner was a good approach. It avoids repeating the same HTML code for every row.

## Rejected

**1. Displaying PHP Variables Without Escaping**

I rejected the approach of directly displaying dynamic values without `htmlspecialchars()`. Escaping dynamic output helps prevent HTML injection and cross-site scripting vulnerabilities.

## Improved

**1. Last Modified Date**

I improved the date-handling approach by using `filemtime()` with `DateTime` and the `America/Chicago` timezone. This displays the correct modification time for the main PHP file using Central Time.

## Testing

I tested both assignments locally using XAMPP.

- SSP01 displayed its HTML and PHP content correctly.
- The external CSS loaded successfully.
- SSP02 displayed its navigation and dynamic weekly planner.
- The weekly planner generated seven rows with study hours from 0.5 to 3.5.
- The missing include-file path was corrected so SSP02 could load successfully.