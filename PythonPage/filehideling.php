<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Main Page</title>
  <link rel="stylesheet" href="filehideling.css">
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
    <h2>File Handling</h2>

    <p>
     Python has several built in funcrtion to create an manipulate files. File handeling involves creating,<br>
     opening, reading and writing amoung other operations. This also involves moving and maneging the flow <br>
     of data across your code and storage devices. Python has two buit-in files, <i>open()</i> and <i>close()</i>
    </p>
    <h3><i>open()</i></h3>
    <p>
      The <i>open()</i> function is uses to creating, reading and reading. The function accepts two argument. <br>
      The first argument is the <i>FILE NAME</i> and the <i>FILE LOCATION</i>. The second argument accepts the <br>
      the <i>MODE</i>. The <i>MODE</i> is teh action you want to take with the file selected. Here the different modes:<br>
    </p>

    <ul class="list-exmaple">
      <li>"r" - opens the file to read</li>
      <li>"rb" - opens the file in binary format</li>
      <li>"r+" - opens the file in reading and writing</li>
      <li>"w+" - opens the file for only wrting (this will over write the exixting file) </li>
      <li>"a" - opens the file for editing or appending data</li>
      <li>"x" - to create a file, raise an error if the file already exits.This will not over the file like "w"</li>
    </ul>
    

    <div class="if-example">
        <pre>
          #This will open the file
          variable = open("FileName","Mode")

          #This will close the file
          variable.close()                   
        </pre>
    </div>

        <!-- This is for opeing the file and setting it to write -->
    
        <h3>Open the file "r"</h3>
    
    <p>
      Create a text file with the name of your choise and write "Hello form the text file!" inside. Write the <br>
      following code and the out-put should be the line writen on the file. There are two ways:
    </p>

    <h4>Option one</h4>
    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
          with open("filename.txt", "r") as file:
            content = file.read()
            print(content)
        </pre>
    </div>
    
    <h4>Option two</h4>
    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
          file = open("filename.txt", "r")
          content = file.read()
          print(content)
          file.close()
        </pre>
    </div>

    <p>
      Both methods should print the following.
    </p>
     <pre class="box" style="background-color:#d3d3d3;">
      Hello form the text file!
    </pre>

    <p>
      Notice that option one uses the key word "with" and option two does not. Both options are good to usesm the only <br>
      difference is that using "with" will automatically closes the file. Onthe other hand, with out using it the file <br>
      had to be close manually.
    </p>

    <!-- binary -->

    <h4>Binary</h4>
    <p>
      To open a file in binary mode, you append the letter 'b' to the mode argument of the open() function. This tells <br>
      Python to treat the file as a stream of raw bytes rather than attempting to decode it as text.
    </p>

     <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
          file = open("filename.txt", "rb")
          content = file.read()
          print(content)
          file.close()
        </pre>
    </div>


    <pre class="box" style="background-color:#d3d3d3;">
         b'Hello form the text file!'
    </pre>
    <p>
      Notice how is the same outp-put, the only difference is the "b" at the biginning, this indicates that you successfully <br>
      open the file in binary mode. Also, it tells the program to treat the file's contents as raw bytes rather than as a text.
    </p>

<!-- for reading and writing r+ -->
    <h3>Open the file for reading and writing "r+" </h3>
    
    <p>
      The mode "r+" opens a file for reading and writing. This means you can read the existing content of the file and also <br>
      write new content or modify existing content within the same file object.
    </p>

    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
        with open("filename.txt", "r+") as file:
            content = file.read()
            print(content)
            file.write("\nBye there")       
        </pre>
    </div>

    <pre class="box" style="background-color:#d3d3d3;">
          Hi there!
          # "bye there" will bee added to the file in a new line
    </pre>

    <p>
      This code uses the mode "r+", which opens the file for reading and writing. First the line <i>content = file.read()</i> sets <br>
      a variable name content to read teh file then print the text. The last line will add "Bye there" to the file in a new line.
    </p>

    <!-- w+  -->

    <h3>Opening the file for writing "w+"</h3>
    <p>
      As the previous examples, we only need to change the mode to "w+". The changes will be notices in the txt file that you <br>
      write too. By using "w+", the content will be overwrite which means that what ever is in the file, it will be replace <br>
      by what you send.
    </p>

    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
        with open("filename.txt", "w+") as file:
            file.write("From the Python file")      
        </pre>
    </div>

    <pre class="box" style="background-color:#d3d3d3;">
          output will show in the txt file
    </pre>
    <p>
      The sentance "From the Python file" will show in the txt file you sent it to replacing what you have on the file.
    </p>


    <!-- append only -->
    <h3>Append-only "a" </h3>
    <p>
      The mode "a" will add the content to the end of the file. It will create the file if the file does not exixts.
    </p>


    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
        with open("filename.txt", "a") as file:
            file.write("\nLast line on the file.")      
        </pre>
    </div>

     <pre class="box" style="background-color:#d3d3d3;">
          output will show in the txt file
    </pre>
    
    <p>
      What ever you have on the file, the text line will be added at the end of the context or the last line.
    </p>

    <h3>Create a file mode "x"</h3>
    <p>
      Mode x is uses to create a file but raise an error when the file already exits.
    </p>

     <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
          try:
              with open("filename.txt", "x") as file:
                  file.write("From the new file")
              print("File successfully created and written")
          except FileExitsError:
              print("File already exists.")     
        </pre>
    </div>

     <pre class="box" style="background-color:#d3d3d3;">
          If the file already exits, the error <i>FileExitsError</i> will be raise.
          If the file does not exist, the program will create the file and will write
          "From the new file" into the file.
    </pre>


    

</div>

</body>
</html>