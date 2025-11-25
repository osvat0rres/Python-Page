<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Main Page</title>
  <link rel="stylesheet" href="mainPage.css">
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
            <a href="pythonfunctions.php">Cheat Sheet</a>
            <a href="pythinfunction2.php">Cheat Sheet 2</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- The main content of the page will be here -->
  <div  class='main' style="background-color: aliceblue;margin-left: 15%;margin-right:5%;">
    <h2>Variables and Data Types</h2>

    <p>
      Variables in python are named locations in computer memory<br> 
      uses to store data. They act as a placeholder for information.<br> 
      that can be use throughtout the program. A <strong>varibale</strong><br>
      is simply a names giving to a value. 
    </p>
    <p>
      Compare to other languages, python uses dynamic typing which <br>
      means you do not need to declre the data type before <br>
      assinging a value to it. The type of the variable will be<br>
      determined base on the value assigned. Before starting to <br>
      work with variables.<br>
      Here is a couple of things that you need to know:
    </p>

    <ul class="notDue">
      <li>Variable names only contain letters, numbers, and underscore</li>
      <li>Spaces are not allowed but underscores can be used to <br>
            seperate words</li>
      <li>Avoid using python key words as names like <i>class</i> and <i>globla<br></i>
           which these words have a particluar perpose</li>
      <li>Try to uses short names that describe the uses of the variable</li>
    </ul>

    <p>
      There are five main different data types <strong>Numeric</strong>,<strong>Dictionary</strong>,<strong>Set</strong>,<br>
      <strong>Sequence</strong>, and <strong>Boolean</strong>. Each of them have there unique perpose. <br>
      We will demonstrate with the folloing code.
    </p>

    <!-- python image diagram -->
    <img class="PythonMap" src="PythonDataTypes.drawio.png" alt="Data type map">

    <!-- This section is for numeric dat types -->
    <h3>Numeric</h3>
    <p>
      Numeric conists of intergers, float, and complex number. Intergers<br>
      represent whole numbers. From posotive to negateive. Floats are numbers<br>
      that contain decimals. Complex number are numbers that consist of two<br>
      parts, a real part and an imaginary part. There can be expressed in the.<br>
      form of: <strong>a + bi</strong>.<br>
      if you are working with curensy, then uses interges
    </p>
    

    <p class="box" style="background-color:#d3d3d3;">
      number = 1 <br>
      float_number = 1.1 <br>
      complex_number = 1 + 4J <br>
      <br>
      print(f"{type(number)}  {number}") <br>
      print(f"{type(float_number)}  {float_number}") <br>
      print(f"{type(complex_number)}  {complex_number}") <br>
    </p>
    <p>
      <strong>Output</strong>
    </p>
    <p class="box" style="background-color:#d3d3d3;">
      < class 'int'> 1 <br>
      < class 'float'> 1.1 <br>
      < class 'complex' > (1+4j)  
    </p>

    <!-- This section is for Sequence data type -->
    <h3>Sequence</h3>
    <p>A sequence data types is a collection of different and<br>
       similar data types that consites of:
    </p>
    <ul class="notDue">
      <li>Strings</li>
      <li>List</li>
      <li>Tuple</li>
    </ul>
    <p>
      Strings are a sequence of characters that are enclosed in single quotes <br>
      double quoates or triple qoutes for multi-line string.There are <br> 
      immutable which mean that they cannot be modifoed after it <br>
      created. Anything inside quotes, python will treat them as strings. Like <br>
      numbers, letters, and symboles.
    </p>

    <p class="box" style="background-color:#d3d3d3;">
    #creating a string <br>
    <br>
    1. &nbsp; name = "python" <br>
    2. &nbsp;name2 = 'python' <br>
    3. &nbsp;name3 = "&nbsp;'name'&nbsp;" <br>
    4. &nbsp;multiline = """ This is a string <br>
    5. &nbsp;                spands multiple lines """<br>
                 
    <br>
    6. &nbsp; print( f&nbsp;"{name}, {name2}, {name3}")
    </p>
    <p>
      <strong>Output</strong>
    </p>
    <p class="box" style="background-color:#d3d3d3;">
    python, python, 'name' 
    </p>

    <p>
      In this output, we creatre three different strings. <i>name</i> and <i>name2</i> <br>
      were created using single qoutes and double qoutes. As you can <br>
      see, there is no difference on using ether or. The variable <i>muiltilne</i> <br>
      defines a <i>Triple-Qoute string</i> which allows us to span multiple lines without <br>
      needing new lines character. I place the varaiable <i>name3</i> to demonstrate <br>
      that places single qoutes inside a double qoute will not cause a syntax error. <br>
      Python will just treatas a mormal character.
    </p>


    <!-- This section is for Dictionary data type -->
    <h3>Dictionary</h3>
    <p>
      A <i>Dictionary</i> is a collection of <i>key:value pair.</i> The collection <br>
      of data in a dictionary is ordered, can be change and does not allow duplicates,<br>
      and they can stored any type of data. Each <i>key</i> can be any type of data <br>
      value as well as the <i>value</i>.
    </p>


    <p class="box" style="background-color:#d3d3d3;">
    #Simple dictionary <br>
    <br>
    1. &nbsp;simple_dic = { <br>
    2. &nbsp;"brand " : "Kia", <br>
    3. &nbsp;"Model" : "Forte", <br>
    4. &nbsp;"year"  : 2023 <br>
    5.  &nbsp;}<br>
  <br>
  6. &nbsp;print(simple_dic) <br>
  5. &nbsp;print(simple_dic["brand "]) <br>
  7. &nbsp;print(simple_dic["Model"]) <br>
  8. &nbsp;print(simple_dic["year"]) <br>     
    <br>
    
    </p>
    <p>
      <strong>Output</strong>
    </p>
    <p class="box" style="background-color:#d3d3d3;">
    {'brand ': 'Kia', 'Model': 'Forte', 'year': 2023} <br> 
    Kia <br>
    Forte <br>
    2023 <br>
    </p>

    <p>
      In line 6, we simply print the dictionary the keys are pair with each value. <br>
      Lines 6-8 demonsatrate how to print the value of each key using the same<br>
      same format as a list.
    </p>

    <!-- This section is for set data type -->
    <h3>Set</h3>
    <p>
      A <i>set</i> is a built-in data structure that represents an unorder collection <br>
      of uniquie, inmutable elements. To create a simple set, you place two paranthesis<br>
      <i>( )</i> in front of the function <i>set</i>. There could be any type of data value<br>
      inside the <i>set</i>.
    </p>

    <p class="box" style="background-color:#d3d3d3;">
    #Simple set <br>
    <br>
    1. &nbsp; a = {1,2,3,4,5} <br>
    2. &nbsp; b = {True, "number",1,1.2(1,2,3)} <br>
    3. &nbsp; c = set([1,2,3]) <br> 
    <br>

    4. &nbsp; print(a) <br>
    5. &nbsp; print(b) <br>
    6. &nbsp; print(c) <br>
 
    </p>
    <p>
      <strong>Output</strong>
    </p>
    <p class="box" style="background-color:#d3d3d3;">
      {1, 2, 3, 4, 5} <br>
      {True, 'number', 1.2, (1, 2, 3)} <br>
      {1, 2, 3} <br>
    </p>
    <p>
      In this example, line 1 demonstrates a simple set. Line b shows that a set can work<br>
      with moltuple different data values. In order for a set to work with a <i>list</i>, <br>
      the <i>set()</i> constructor has to be implemented like in line 3.
    </p>

    <!-- This section is for Boolen data type -->
    <h3>Boolean</h3>
    <p>
      A <i>boolean</i> is one of the easies data types to work with. This is because it<br>
      only has two properties to work with, <i>True</i> and <i>False</i>. In most cases<br>
      is used to represent the truth of an expression.
    </p>

    <p class="box" style="background-color:#d3d3d3;">
    # Boolean expressions <br>
    <br>
    1. &nbsp; a = () #This will return False as x is empty <br>
    2. &nbsp; b = (1) #This will return True as is a non empty interger <br>
    3. &nbsp; c = {} #This will return False as is an empty set <br>
    <br>
    4. &nbsp; print(bool(a)) <br>
    5. &nbsp; print(bool(b)) <br>
    6. &nbsp; print(bool(c)) <br>

    </p>
    <p>
      <strong>Output</strong>
    </p>

    <p class="box" style="background-color:#d3d3d3;">
      False <br>
      True <br>
      False <br>
    </p>

    <p>
      Click in the following topics to learn more.

      <ul class="list">
        <li><a href="#">list</a></li>
        <li><a href="#">set</a></li>
        <li><a href="#">Tuple</a></li>
        <li><a href="#">Dictionary</a></li>
        <li><a href="#">Boolean</a></li>
      </ul>
    </p>

  </div>
 



</body>
</html>


