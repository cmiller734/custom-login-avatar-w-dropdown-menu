# Wordpress - Custom Login Avatar With Dropdown Menu Plugin

This WordPreess plugin replaces the default "Log In" menu text with a user's initials when they are logged in. It is useful for replacing a simple "Log In"/"Log Out" button in place of a dropdown menu which appears when a user is logged in.

Logged out:  

![An image showing a "log in" button](images/logged-out.png).  
 
Logged in:  
![An image showing a "log out" menu under a "user initials" avatar](images/logged-in.png). 


## How do I use this plugin?

This plugin generates shortcodes which can be dynamically inserted into your WordPress HTML. I used Elementor when I implemented it live. It relies on JavaScript which can be added to your main JavaScript file or added via HTML code. It also relies on custom CSS.

### Step 1 - Add the included PHP to your functions.php file in your Child Theme or in a Code Snippets plugin

This is responsible for creating the shortcode which you will add on the front end.

### Step 2 - Add shortcode

Look at the PHP file and add the shortcode "user_initials_only" to your front end code where you want the login avatar to go.

### Step 3 - Add JavaScript

In your main JavaScript file, a utility like "HTML Snippet" in Elementor Pro, or a code snippets plugin like Code Snippets, add the JavaScript you fine in custom-login-avatar.js to your site.

### Step 4 - Add CSS

**Important!** the CSS must be modified to match your HTML. I first used this plugin on a Shopify theme. There is little modification needed.

Add the CSS to your main WordPress theme in Appearance (or wherever you add CSS)

### Step 5 - Test 

Log in and out and observe the toggling of the user initials.

## Troubleshooting

This is a simple plugin and very little configuration or troubleshooting should be needed. Add logs to your PHP and JavaScript console as needed if it doesn't "just work".







