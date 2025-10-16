<?php

// !== is not an identical, it will gonna return true if are not the same
// it will gonna check in the registration.html, checking if the set exist or an empty string.
// isset will returns the value true if a variable is a set else return false if its null.
if (isset($_POST ['first-name']) && $_POST ['first-name'] !== '' && 
    isset($_POST ['age']) && $_POST ['age'] !== '' && 
    isset($_POST ['gender']) && $_POST ['gender'] !== '' && 
    isset($_POST ['quote-in-life']) && $_POST ['quote-in-life'] !== '') {
    
// I have 4 variables $firstname, $age, $gender, $quoteinlife
// the $_POST is from the form data
// while the ['first-name'], ['age'], ['gender'], ['quote-in-life'] are the name="" in the registration.html
    $firstname = $_POST ['first-name'];
    $age = $_POST ['age'];
    $gender = $_POST ['gender'];
    $quoteinlife = $_POST ['quote-in-life'];

    // Output of the results
    //// when I click the button in the registration.html it will automatically goes in here.
    echo "<h2> Registration Successful! </h2> ";
    echo "You are " . $firstname;
    echo ", a " . $age . "years old " . $gender . ".";
    echo "Your motto in life is: " . $quoteinlife;

} else {
    // If one or more  are missing or empty in the registration.html it will goes here.
    echo "<h2> Error: Incomplete Registration! </h2>";
    echo "<p> Please go back and fill it all </p>";
}

?>
