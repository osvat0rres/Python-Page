<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Main Page</title>
  <link rel="stylesheet" href="loopsPage.css">
</head>

<body style="background-color: rgb(189,187,187);">

 <!-- Main page header -->
  <h1 class="main-header" style="background-color: aliceblue;">Python Fundemantals</h1>

  <!-- menu bar and dropdown menu -->
  <div class='navbar'>
    <a href="#homepage">Home</a>
    <a href="anotherlink">link page two</a>
    
    <div class="dropdown">
      <button class="dropbtn"> Other content
        <id class="fa fa-caret-down"></id>
      </button>

      <div class="dropdown-content">

        <div class="header">
          <h2>Dropdown menu</h2>
        </div>

        <div class="row">
          <div class="column">
            <h3>Getting Started</h3>
            <a href="mainPage.php">Variables and Data Types</a>
            <a href="conditionalStatements.php">Conditional Stataments</a>
            <a href="loops.php">Loops</a>
          </div>
          
          <div class="column">
            <h3>Advance topics</h3>
            <a href="functions.php">Functions</a>
            <a href="columm2">Classes</a>
            <a href="column2">File Handeling</a>
          </div>

          <div class="column">
            <h3>Other Topics</h3>
            <a href="#1">Python Functions</a>
            <a href="#2">menu 2</a>
            <a href="#3">How to...</a>
          </div>
        </div>
      </div>
    </div>
  </div>

<!-- This will be the main content of the page -->

<div class="main" style="background-color: aliceblue; margin-left:15%;margin-right: 5%;padding-bottom: 5%;margin-bottom: 10%;">
    <h2>Loops</h2>

    <p>
        A <i>For loop</i> in python is a control structure that lets you repeat a block of<br>
        code for each item in a sequence or any iterable object. Some sequence that can be <br>
        iterable can be list, tuple, string, range, or dictionary. This means that instead of<br>
        writing the same code multiple times, you can uses a <i>foor loop</i> to automatically<br>
        go though each element and perform actions on it.
 
    </p>

    <h3>For-loops</h3>
    
    <div class="if-example">
        <pre>
            for variable in sequence:
                #code
        </pre>
    </div>

    <p>
        The pseudocode avobe gives a simple structore of a <i>for-loop</i>. The word <i>for</i><br>
        is a keyword that starts the loop. <i>Variable</i> is a temporary name that takes the value <br>
        of each item in the sequence (one at a time). <i>in</i> keyword that connects the variable <br>
        with the sequence. <i>sequence</i> the iterable object (list, tuple, string, range, dictionary, etc.).
    </p>

    <p class="box" style="background-color:#d3d3d3;">
    <br>
    1.&nbsp; #Simple loop <br>
    2.<br>
    3.&nbsp;numbers = [1,2,3,4,5]<br>
    4. <br>
    5.&nbsp; for i in numbers:<br>
    6.&nbsp;&nbsp;&nbsp;&nbsp; print(i,end")
    </p>
    <p>
      <strong>Output</strong>
    </p>
    <p class="box" style="background-color:#d3d3d3;">
    12345
    </p>
    <p>
    This code uses a for loop to go through each element in the list ['1','2','3','4','5'].<br>
     In each iteration, the current element is stored in the variable i, and then print(i, end="") <br>
     prints it. The end="" argument prevents Python from moving to a new line after each print, so <br>
     all the numbers are displayed side by side. As a result, the loop runs five times and produces <br> 
     the output 12345.
    </p>

    <h3>While loops</h3>
    <p>
      A while loop is a control flow statement that keeps running a block of code as long as a <br>
      giving condition is true. The main difference from a foor loop is that a <i>for loop</i> run<br>
      over a fixed sequence (like a list), while a <i>while loop</i> runs until a condition is no longer true
    </p>

      
    <div class="if-example">
        <pre>
            while condition:
                #code
        </pre>
    </div>

    <p class="box" style="background-color:#d3d3d3;">
    <br>
    1.&nbsp; #Simple while loop <br>
    2.<br>
    3.&nbsp;number = 1<br>
    4. <br>
    5.&nbsp; while number <= 4:<br>
    6.&nbsp;&nbsp;&nbsp;&nbsp; print(number)<br>
    7.&nbsp;&nbsp;&nbsp;&nbsp; number += 1
    </p>
    <p>
      <strong>Output</strong>
    </p>
    <p class="box" style="background-color:#d3d3d3;">
      1 <br>
      2 <br>
      3 <br>
      4 <br>
    </p>

    <p class="lastP">
    This code starts by setting a variable called number to 1. Then, it uses a while loop that keeps <br>
    running as long as number is less than or equal to 4. Inside the loop, the program prints the current <br>
    value of number and then increases number by 1. This process repeats: the loop prints 1, then 2, then 3, <br> 
    then 4. When number becomes 5, the condition number <= 4 is no longer true, so the loop stops. As a result, <br>
    the program prints the numbers 1 through 4 in order.
    </p>


</div>

</body>
</html>
