<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Main Page</title>
  <link rel="stylesheet" href="functions.css">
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
            <a href="classes.php">Classes</a>
            <a href="filehideling.php">File Handeling</a>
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
    <h2>Functions</h2>

    <p>
    A <i>function</i> is a reusable block of code that’s written to carry out a specific task. Instead of <br>
    writing the same code repeatedly whenever you need that task done, you can simply “call” the function <br>
    and it will run the instructions inside it. This makes your program shorter, cleaner, and easier to <br>
    manage. If you need to perform the same operation many times, you don’t have to rewrite the steps—just <br>
    call the function as often as needed, possibly with different inputs. Functions help organize code, <br>
    reduce repetition, and make it easier to reuse logic throughout a program.<br>
    </p>

    <div class="if-example">
        <pre>
           def function_name(parameters):
                #code block (what the function will due)

                return result
             
            print(function_name())    
                   
        </pre>
    </div>

    <h3>Passing informatin to a function</h3>

    <p>
    In Python, when a function is called, data is sent into the function using arguments. These arguments <br>
    are captured by parameters listed in the function's definition. Here's how it works: When you create a <br>
    function, you can list one or more parameters inside the parentheses next to the function name. These <br>
    parameters behave like local variables within the function, temporarily storing the values passed in during <br> 
    the function call. This allows the function to work with those values to perform its task. <br>
    
    </p>

    <h4>Here are the types of arguments: </h4>

    <ul class="list-example">
      <li>Positional arguments</li>
      <li>Keyword arguments</li>
      <li>Default arguments</li>
      <li>Arbitary argument</li>
    </ul>



<!-- this is for the first positional example -->

    <h4>Positional Arguments</h4>

    <div class="if-example">
        <pre>
          def function_name(#positional parameter):
               #code

          function_name(#variable)
          
        </pre>
    </div>
    
    <p>
      A positional argument is an argument that is passed to a function based on its position <br>
      in the function call — not by name.This means the order matters: the first argument you <br>
      pass goes to the first parameter, the second argument goes to the second parameter, and so on. <br>
    </p>


    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
          def fucntion_name(fname,lname): #fname and lname are parameters
              print(f"Hello, {fname} {lname}")
              
          first_name = "Chris"  #first name is an argument
          last_name = "Miller"  #last name is an argument
          fucntion_name(first_name,last_name) 
                   
        </pre>
    </div>
    <pre class="box" style="background-color:#d3d3d3;">
      Hello, Chris Miller
    </pre>

<!-- Keywords arguments -->
    <h4>Keywords Arguments</h4>
    <div class="if-example">
        <pre>
        def funtion_name(parameter1,prameter2):
              #code

        funtion_name(parameter1="Keywords argument",parameter2="Keyword Arguments")
        </pre>
    </div>

    <p>
    A keyword argument is a name–value pair that you pass to a function, explicitly specifying which <br>
    value belongs to which parameter to avoid confusion. A keyword-only argument is one that must be passed<br>
    using its parameter name when calling the function, which improves code readability and helps prevent errors.
    </p>

    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
        def student(name,id):
             print(f"Name: {name}")
              print(f"ID: {id}")

        print(student(name="Chris",id="12345"))      
        </pre>
    </div>
    <pre class="box" style="background-color:#d3d3d3;">
      Name: Chris
      ID: 1234
    </pre>

    <!-- Default argument -->

    <h4>Default Arguments</h4>
    <div class="if-example">
        <pre>
          def fucntion_name(paramter="name")
               #code
          
          print(funtion_name)

        </pre>
    </div>

    <p>
    A default argument in a python funtion is a value assigned to a parameter in the function's <br>
    definitaion. Or a value that is automatically assigned to a function paramerter if no argument is<br>
    provided for that parameter when the function is called.
    </p>

    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
          def funtion_name(name="John",id="1234")
              print(f"Name: {name}, ID={id}")      
        </pre>
    </div>
    <pre class="box" style="background-color:#d3d3d3;">
      Name: John, ID: 1234
    </pre>

    <h4>Arbitary arguments</h4>
    <div class="if-example">
        <pre>
          def fucntion_name(*args or **kwargs)
               #code          
          print(funtion_name(paramters))

        </pre>
    </div>
    <p>
      Arbitary argument allows a function to accept a variable number of arguments - that is, <br>
      you don't need to know ahead of time how many argument will be passed. The name <i>args</i><br>
      or <i>kwargs</i> does not matter, the name can be change as long as it has the <br>
      asterisks before. Each of the two different paramerts have different funtionalaties. <br>
      <i>args</i> collect positional argument and <i>kwards</i> collect keywords arguments.
     </pr>

     <h4>Example of *args</h4>

    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
        def add(*args):
            total = 0
            for arg in args:
                total += arg
        
        return total

         print(add(1,2,3,4))
                 
        </pre>
    </div>
    <pre class="box" style="background-color:#d3d3d3;">
      10
    </pre>

    <h4>Example of **kwargs</h4>
    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
          def function(**kwards):
              for key, value in kwards.items():
                    print(f"{key} : {value}")
          
          function(name="John", age=30, city="Los Angeles")
                 
        </pre>
    </div>
    <pre class="box" style="background-color:#d3d3d3;">
      name : John
      age : 30
      city : Los Angeles
    </pre>
    

</div>

</body>
</html>
