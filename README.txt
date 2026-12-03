LANKA WANDER - SETUP
====================
your-site/
  index.html     the website
  login.php      admin page (first visit: create your password)
  submit.php     saves the visitor form
  data/          visitor details are stored here (blocked from the web)
  images/        put your photos here (see images/README.txt)

1. Upload the whole folder to your PHP web host (PHP 7.4 or newer),
   for example into public_html.
2. Open  yoursite.com/login.php  once and create your admin password.
3. Make sure the data/ folder is writable by the web server.
4. Upload your photos to images/ using the names in images/README.txt.
5. To add more destinations, edit the EXTRA block near the top of index.html.

Test on your own computer:  open a terminal in this folder and run
  php -S localhost:8000
then visit http://localhost:8000
