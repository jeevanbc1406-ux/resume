# Campus Lab | Programming Assignment 2
Jeevan BC, Bangalore Institute of Technology

## Aim
Build an online workshop form and display a formatted, printable registration copy using HTML, CSS, JavaScript, jQuery and PHP.

## Run
With PHP 8 installed, open a terminal in this folder and run `php -S localhost:3000 -t public`. Visit http://localhost:3000/. Alternatively, copy the contents of public into C:/xampp/htdocs/assignment2, start Apache in XAMPP and visit http://localhost/assignment2/. Opening the PHP file directly in a browser will not execute PHP.

## Demonstrate
1. Enter a sample name, 1BI24CS001, student@example.com and 9876543210. Select a branch, semester and workshop.
2. Click Register. PHP reads the POST fields, validates each value, checks the dropdown choices and escapes the text before displaying the registration.
3. Click Print / Save PDF. Use New registration to start over.
4. Try an invalid phone number or a missing field to demonstrate validation.

The application is a classroom demo. It does not save submissions or email receipts. Use sample data. The local jQuery 3.7.1 file is distributed under the MIT license. script.js handles USN formatting, mobile validation and printing. style.css controls desktop, mobile and print layouts.

## Public deployment with Render
In the Render dashboard select New > Web Service. Connect GitHub and select jeevanbc1406-ux/resume. Choose branch assignment-2, runtime Docker, and the Free instance. Leave Root Directory blank. Deploy and test the assigned onrender.com URL with the example above. The master branch hosts Assignment 1 separately. Do not merge these branches.
