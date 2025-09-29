<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP VARIABLES</title>
</head>

<body>
    <p>
        <?php
        echo "<b>Note:</b> Variables are \"containers\" for storing information.";
        ?>
    </p>

    <h2>
        <?php
        echo "Creating (Declaring) PHP Variables";
        ?>
    </h2>

    <h3>
        <?php
        echo "Example";
        ?>
    </h3>

    <p>
        <?php
        echo "<pre>     \$x = 5;</pre>";
        echo "<pre>     \$y = \"John\";</pre>";
        ?>
    </p>

    <p>
        <?php
        echo "In the example above, the variable <b>\$x</b> will hold the value <b>5</b> , and the variable <b>\$y</b> will hold the value <b>\"John\"</b>.";
        echo "<br>";
        echo "<br>";
        echo "<b>Note:</b> When you assign a text value to a variable, put quotes around the value.";
        echo "<br>";
        echo "<b>Note:</b> Unlike other programming languages, PHP has no command for declaring a variable. It is created the moment you first assign a value to it.";
        echo "<br>";
        echo "<br>";
        echo "<i>Think of variables as containers for storing data.</i>";
        ?>
    </p>

    <p>
        <?php
        echo "=========================================================================================================================================================";
        ?>
    </p>

    <h2>
        <?php
        echo "PHP Variables";
        ?>
    </h2>

    <p>
        <?php
        echo "A variable can have a short name (like <b>\$x</b> and <b>\$y</b>) or a more descriptive name (<b>\$age, \$carname, \$total_volume</b>).";
        ?>
    </p>

    <p>
        <?php
        echo "Rules for PHP variables:";
        echo "<ul>";
        echo "<li>A variable starts with the <b>$</b> sign, followed by the name of the variable</li>";
        echo "<li>A variable name must start with a letter or the underscore character</li>";
        echo "<li>A variable name cannot start with a number</li>";
        echo "<li>A variable name can only contain alpha-numeric characters and underscores (A-z, 0-9, and _ )";
        echo "<li>Variable names are case-sensitive (<b>\$age</b> and <b>\$AGE</b> are two different variables)</li>";
        echo "</ul>";
        echo "<i>Remember that PHP variable names are case-sensitive!</i>";
        ?>
    </p>

    <p>
        <?php
        echo "=========================================================================================================================================================";
        ?>
    </p>

    <h2>
        <?php
        echo "Output Variables";
        ?>
    </h2>

    <p>
        <?php
        echo "The PHP echo statement is often used to output data to the screen.";
        echo "<br>";
        echo "The following example will show how to output text and a variable:";
        ?>
    </p>

    <h3>
        <?php
        echo "Example";
        ?>
    </h3>

    <p>
        <?php
        echo "<pre>     \$txt = \"W3Schools.com\";</pre>";
        echo "<pre>     echo \"I love \$txt!\";</pre>";
        echo "The following example will produce the same output as the example above:";
        ?>
    </p>

    <h3>
        <?php
        echo "Example";
        ?>
    </h3>

    <p>
        <?php
        echo "<pre>     \$txt = \"W3Schools.com\"</pre>";
        echo "<pre>     echo \"I love \" . \$txt . \"!\";</pre>";
        echo "The following example will output the sum of two variables:";
        ?>
    </p>

    <h3>
        <?php
        echo "Example";
        ?>
    </h3>

    <p>
        <?php
        echo "<pre>     \$x = 5;</pre>";
        echo "<pre>     \$y = 4;</pre>";
        echo "<pre>     \$x + \$y;</pre>";
        echo "<b>Note:</b> You will learn more about the echo statement and how to output data to the screen in the <u>PHP Echo/Print chapter.</u>";
        ?>
    </p>

    <p>
        <?php
        echo "=========================================================================================================================================================";
        ?>
    </p>

    <h2>
        <?php
        echo "PHP is a Loosely Typed Language";
        ?>
    </h2>

    <p>
        <?php
        echo "In the example above, notice that we did not have to tell PHP which data type the variable is.";
        echo "<br>";
        echo "<br>";
        echo "PHP automatically associates a data type to the variable, depending on its value. Since the data types are not set in a strict sense, you can do things like adding a string to an integer without causing an error.";
        echo "<br>";
        echo "<br>";
        echo "In PHP 7, type declarations were added. This gives an option to specify the data type expected when declaring a function, and by enabling the strict requirement, it will throw a \"Fatal Error\" on a type mismatch.";
        echo "<br>";
        echo "<br>";
        echo "You will learn more about <b>strict</b> and <b>non-strict</b> requirements, and data type declarations in the <u>PHP Functions</u> chapter.";
        ?>
    </p>

    <p>
        <?php
        echo "=========================================================================================================================================================";
        ?>
    </p>

    <h2>
        <?php
        echo "Variable Types";
        ?>
    </h2>

    <p>
        <?php
        echo "PHP has no command for declaring a variable, and the data type depends on the value of the variable.";
        ?>
    </p>

    <h3>
        <?php
        echo "Example";
        ?>
    </h3>

    <p>
        <?php
        echo "<pre>     \$x = 5;          // \$x is an integer</pre>";
        echo "<pre>     \$y = \"John\";    // \$y is a string</pre>";
        echo "<pre>     \$x;</pre>";
        echo "<pre>     \$y;</pre>";
        ?>
    </p>

    <p>
        <?php
        echo "PHP supports the following data types:";
        echo "<ul>";
        echo "<li>String</li>";
        echo "<li>Integer</li>";
        echo "<li>Float (floating point numbers - also called double)</li>";
        echo "<li>Boolean";
        echo "<li>Array</li>";
        echo "<li>Object</li>";
        echo "<li>NULL</li>";
        echo "<li>Resource</li>";
        echo "</ul>";
        ?>
    </p>

    <p>
        <?php
        echo "=========================================================================================================================================================";
        ?>
    </p>

    <h2>
        <?php
        echo "Get the Type";
        ?>
    </h2>

    <p>
        <?php
        echo "To get the data type of a variable, use the <b><u>var_dump()</u></b> function.";
        ?>
    </p>

    <h3>
        <?php
        echo "Example";
        ?>
    </h3>

    <p>
        <?php
        echo "The <b><u>var_dump()</u></b> function returns the data type and the value:";
        echo "<pre>     \$x = 5;</pre>";
        echo "<pre>     var_dump(\$x);</pre>";
        ?>
    </p>

    <h3>
        <?php
        echo "Example";
        ?>
    </h3>

    <p>
        <?php
        echo "See what <b><u>var_dump()</u></b> returns for other data types:";
        echo "<pre>     var_dump(5);</pre>";
        echo "<pre>     var_dump(\"John\");</pre>";
        echo "<pre>     var_dump(3.14);</pre>";
        echo "<pre>     var_dump(true);</pre>";
        echo "<pre>     var_dump([2, 3, 56]);</pre>";
        echo "<pre>     var_dump(NULL);</pre>";
        ?>
    </p>

    <p>
        <?php
        echo "=========================================================================================================================================================";
        ?>
    </p>

    <h2>
        <?php
        echo "Assign String to a Variable";
        ?>
    </h2>

    <p>
        <?php
        echo "Assigning a string to a variable is done with the variable name followed by an equal sign and the string:";
        ?>
    </p>

    <h3>
        <?php
        echo "Example";
        ?>
    </h3>

    <p>
        <?php
        echo "<pre>     \$x = \"John\";</pre>";
        echo "<pre>     echo \$x;</pre>";
        echo "String variables can be declared either by using double or single quotes, but you should be aware of the differences. Learn more about the differences in the <u>PHP Strings chapter</u>.";
        ?>
    </p>

    <p>
        <?php
        echo "=========================================================================================================================================================";
        ?>
    </p>

    <h2>
        <?php
        echo "Assign Multiple Values";
        ?>
    </h2>

    <p>
        <?php
        echo "You can assign the same value to multiple variables in one line:";
        ?>
    </p>

    <h3>
        <?php
        echo "Example";
        ?>
    </h3>

    <p>
        <?php
        echo "All three variables get the value \"Fruit\":";
        echo "<pre>     \$x = \$y = \$z = \"Fruit\";</pre>";
        ?>
    </p>

    <p>
        <?php
        echo "=========================================================================================================================================================";
        echo "<br>";
        echo "=========================================================================================================================================================";
        ?>
    </p>

    <p>
        <?php
        echo "<a href='https://www.w3schools.com/php/php_variables.asp'><b>SOURCE:</b> https://www.w3schools.com/php/php_variables.asp</a>";
        ?>
    </p>

</body>

</html>