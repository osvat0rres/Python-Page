<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="conditionalStatement.css">
</head>

<body style="background-color: rgb(189,187,187)">

    <!-- Main page header -->
    <h1 class="main-header" style="background-color: aliceblue;">Python Fundementals</h1>
    
    <!-- Menu bar and dropdown menu -->
    <div class="navbar">
        <a href="#homepage">Home</a>
        <a href="anotherrlink">Link page two</a>

        <div class="dropdown">
            <button class="dropbtn"> Other Content
                <id class="fa fa-carent-down"></id> 
            </button>

            <div class="dropdown-content">

                <div class="header">
                    <h2>Dropdown Menu</h2>
                </div>

                <div class="row">
                    <div class="column">
                        <h3>Getting Started</h3>
                        <a href="mainPage.php">Variables and Data Types</a>
                        <a href="conditionalStatements.php">Conditional Stataments and while loops</a>
                        <a href="loops.php">Loops</a>
                    </div>
                    
                    <div class="column">
                        <h3>Advance topics</h3>
                        <a href="functions.php">Functions</a>
                        <a href="columm2">Classes</a>
                        <a href="column2">File Handeling</a>
                    </div>

                    <div class="column">
                        <h3>Other topics</h3>
                        <a href="#1">Pyhton Functions</a>
                        <a href="#2">menu 2</a>
                        <a href="#3">How to...</a>

                    </div>        
                </div>
            </div>
        </div>
    </div>

<!-- This is the main content of the page -->

<div class="mian" style="background-color: aliceblue; margin-left: 15%;margin-right:5%;padding-bottom: 5%;margin-bottom: 10%;">
    <h2>Conditional Statements</h2>

    <p>
        In python, conditional statement refere to blocks of code been executed<br>
        base on a specific conditions. Theses condiotions are usually expressions<br>
        that evaluate to either <i>True</i> or <i>False</i>. The primary condiotionl<br>
        statemensts are:
    </p>

    <ul class="list">
        <li>if</li>
        <li>elif (else if)</li>
        <li>else</li>
    </ul>

    <p>
        We can use logical conditions from mathematics in python to show the uses of <br>
        each conditional statement:
    </p>

    <ul class="list">
        <li>Equals: <i>x == y</i></li>
        <li>Less then: <i>x < y </i></li>
        <li>Greater than: <i>a > b</i></li>
        <li>Not Equals to: <i>x != y</i></li>
        <li>Less then or equal:<i> x <= b</i></li>
        <li>Greater than or equal too: <i>a >= b</i></li>
    </ul>


    <h3>if statement</h3>

    <p>
        The <i>if</i> statement is the most basic form and the most uses not only<br>
        in python but in many other languages too. This statement allows a program<br>
        to execute a block of code only if a giving condition is <i>True</i>, other <br>
        wise, the <i>if</i> condition will be ignore and the program will continue.
    </p>
    <!-- This is the blue box -->
    <div class="if-example">
        <pre>
            if condition (True)
               #This code will execute
               code 
               code

            #if condition false 
            code
            code
        </pre>
    </div>

    <!-- The example code for the if statement -->

    <p class="box" style="background-color:#d3d3d3;">
    1. &nbsp; #This statement will not run <br>
    2. &nbsp; number = 3<br>
    3. <br>
    4. &nbsp;if number == 1: "&nbsp;'name'&nbsp;" <br>
    5. &nbsp; &nbsp;  print("The number is equal to 1") <br>
    6.<br>
    7.&nbsp; number_two = 3<br>
    8.&nbsp; if number_two == 3:<br>
    9.&nbsp; &nbsp; print("The number is equal to 3")
    </p>
    <p>
      <strong>Output</strong>
    </p>
    <p class="box" style="background-color:#d3d3d3;">
    The number is equal to 3
    </p>

    <P>
        In this example, on line number 3 and 7 we declare two variables with the same<br>
        value, but we only see the output of one. This is because the first statemnt is<br>
        not true, so the compilor ignores it and moves on with the program. This <br>
        demontrates how a simple comditional statement works.
    </P>

    <!-- This is where them else statement starts  -->
    <h3>else</h3>
    <p>
    The final conditional statement is the <i>else</i> statement. The else statement is used at the end of<br>
    an <i>if-elif</i> chain to catch all remaining cases that didn't match in earlier conditions.
    </p>

    <div class="if-example">
        <pre>
            if conditions(True)
              #This code will execute
            else:
                #This code will execute
        </pre>
    
    </div>

    <p class="box" style="background-color:#d3d3d3;">
    1.&nbsp;score = 60 <br>
    2. <br>
    3. &nbsp;if score >= 60: <br>
    4. &nbsp;&nbsp;print("Passs") <br>
    5. &nbsp;else: <br>
    6. &nbsp;&nbsp;print("Fail")
    </p>

    <p>
      <strong>Output</strong>
    </p>
    <p class="box" style="background-color:#d3d3d3;">
    Pass
    </p>
    <p>
        In this example,the else statement provides an alternative action if the if condition (score >= 50) is <br>
        false. If the score is less than 50, the else block runs and prints "Fail". It ensures that the program <br>
        has a response for scores that do not meet the passing criteria.
    </p>

    <!-- This is the elif statement -->
    <h3>elif (else if)</h3>
    <p>
        The <il>elif</il> conditional stament is and additional step that allows you <br>
        to check for additinal statement in the program. It basicaly states "if the previous <br>
        step does not work, then try this step."
    </p>

    <div class="if-example">
        <pre>
            if condition (True)
               #This code will execute
            elif condition (True):
                #This code will execute
            else:
                #If none of the contions are true
                #this code will execute
        </pre>
    </div>

    <p class="box" style="background-color:#d3d3d3;">
    1.&nbsp;score = 100 <br>
    2. <br>
    3. &nbsp;if score >= 90: <br>
    4. &nbsp;&nbsp;print("Grade: A") <br>
    5. &nbsp;elif score >= 80: <br>
    6. &nbsp;&nbsp;print("Grade: B")<br>
    7. &nbsp;elif score >= 70:<br>
    8. &nbsp;&nbsp;print("Grade: C")<br>
    9. &nbsp;elif score >= 60:<br>
    10.&nbsp;&nbsp;print("Grade: D")<br>
    11.&nbsp;else:<br>
    12.&nbsp;&nbsp;Print("Grade: F")<br>

    </p>

    <p>
      <strong>Output</strong>
    </p>
    <p class="box" style="background-color:#d3d3d3;">
    Grade: A
    </p>

    <p>
        In this example, the code evaluates a numerical score and print the corresponding <br>
        letter gadre based on the standerd grading critiria. It starts by checking if the score <br>
        is 90 or higher, in which case it prints "Grade: A". If not, it checks if the score is 80 or <br>
        higher for a B, 70 or higher for a C, 60 or higher for a D, and anything below 60 results in an F.<br>
        The if-elif-else structure ensures that only the first true condition is executed, making the code <br>
        efficient and easy to read. In this specific case, since the score is 100, it prints "Grade: A".

    </p>

</div>

         


</body>
</html>