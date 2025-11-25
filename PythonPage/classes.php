<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Main Page</title>
  <link rel="stylesheet" href="classes.css">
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
    <h2>Classes</h2>

    <p>
      Classes are a fundamental concept in object-oriented programing (OOP). They act as blueprints <br>
      for creating objects, allowing you to bundle data (call attributes) and functionality (call methods)<br>
      into a single, organized unit.
    </p>
    <p>
      By using classes, you can model real-world entities and situations in code, making programs more <br>
      organized, reusable, and easier to maintain. Onece a class is defined, you can create multiple objects <br>
      (instance) from it - each object having there own unique data but sharing the same behavior defined <br>
      by the class.
    </p>

    <p>
      Each class is made up of different elements:
    </p>

    <ul class="list-exmaple">
      <li>attributes</li>
      <li>instance</li>
      <li>methods</li>
    </ul>



    <div class="if-example">
        <pre>
           def function_name(parameters):
                #code block (what the function will due)

                return result
             
            print(function_name())    
                   
        </pre>
    </div>
   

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

    <!-- attributes -->
     <h3>Attributes</h3>
     <p>
      In pyhton, classes uses values associated with an object call attributes.There are  <br>
      two types, <i>class attributes</i> and <i>instance attributes</i>. Class attributes are <br>
      variables defined with in the class but outside any methods. They are share by all instances<br>
      Instance attributes are variables that belong specifically to an object of a class and are typically <br>
      defined within the __init__method ( the contructor) using self.attribut_name. 
    </p>

    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
            class classroom:
                
                #class attribute
                course = "Computer sience"
                
                #instance attributes
                def __init__(self,room,num_student,semester_type):
                    self.room = room 
                    self.num_student = num_student
                    self.semester_type = semester_type
                
                def class_info(self):
                    print("Room number: ", self.room)
                    print("Number of student: ", self.num_student) 
                    print("Semester type: ",self.semester_type)
                    
             #instance        
            class1 = classroom("cps123",25, "Term") 


            print("Course: ",class1.course)
            class1.class_info()
        </pre>
    </div>
    <pre class="box" style="background-color:#d3d3d3;">
      Cource:  Computer sience
      Room number:  cps123
      Number of student:  25
      Semester type:  Term     
    </pre>

    <p>
      This Python code defines a class called classroom that models a classroom setup. It includes a class <br>
      attribute cource  set to "Computer sience", which is shared across all instances. The __init__ method <br> 
      initializes instance attributes such as the room number, number of students, and the semester type when <br>
      a new object is created. The class_info() method prints these details but does not return any value. <br>
      An instance of the class named class1 is created with specific values, and its cource attribute and <br>
      class_info() method are accessed. <br>
      </p>

      <!-- This section is for the section instance -->

      <h3>Instance</h3>
      <p>
        An instance of a class in Python is an individual object that is created based on the class definition, containing <br>
        its own data (attributes) and capable of using the methods defined in that class. In the previous example, "class1" <br>
        will be the instance of the classroom. 
      </p>
      
      <ul class="list-exmaple">
        <li>classroom -> blueprint</li>
        <li>class1 -> instance of the classroom (the actual object created )</li>
        <li>values inside contructor __init__ -> data specific to the instance</li>
      </ul>


    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
          class Person:
              def __init__(self,name,age):
                  self.name = name
                  self.age = id
              
              #instance method    
              def func(self):
                  print("Name: ", self.name)
                  print("Age: ", self.id)
                  
              #instance of the class Person
              person = Person("Erick",24)
              person.func()
        </pre>
    </div>
    <pre class="box" style="background-color:#d3d3d3;">
          Name: Erick
          Age: 24
    </pre>

    <p>
      In this code, the <i>instance method</i> is the function <i>func()</i> inside the class Person.<br>
      The line <i>peroson = Person("Erick",24) </i> is creating an instane of the class <i>Person</i>.
    </p>

    <!-- This section is methods -->
    <h3>Methods</h3>
    <p>
      Methods are function definded within in the class that operate with the data with in the class.<br>
      In the previous example, <i>def func(self)</i> is an exmpale of a class method. Is created within <br>
      the class and it uses the data that is inside the class.
    </p>
  
    <h2 class="inheritance">Inheritance</h2>

    <p>
      Inheritance is a key concept in object oriented programing (OOP). Inheritance is a way to create a <br>
      new class (derived or child class) based on a previous class (base or perent class). Derived classes <br>
      inherit attributes and methods form other classes to promote uses code, organization, and extensibility.
    </p>

    <div class="if-example" style="background-color:#d3d3d3;">
        <pre>
          #parent class
          class company:
              #class attebutes
              def __init__(self,pay_rate,hours,departments):
                  self.pay_rate = pay_rate
                  self.hours = hours
                  self.department = departments

              #class method   
              def employee(self):
                  print("Pay per hour: $", self.pay_rate)
                  print("Maximun amount of hours per week:", self.hours)
                  print("Department:", self.department)
                  
        
          #child class
          class Maneger(company):
                
                #class method 
                def maneger(self):
                    print("Pay per hour: $", self.pay_rate)
                    print("Maximun amount of hours per week:", self.hours)
                    print("Department:", self.department)
        
          #class instance
          worker = company(22,40,"Tech")
          boss = Maneger(30,50,"Tech")

          worker.employee()
          print("\n")
          boss.maneger()
         
        </pre>
    </div>
    <pre class="box" style="background-color:#d3d3d3;">
            Pay per hour: $ 22
            Maximun amount of hours per week: 40
            Department: Tech


            Pay per hour: $ 30
            Maximun amount of hours per week: 50
            Department: Tech
     
    </pre>

    <p>
      Inheritance is demonstrated through the Maneger class, which inherits from the company class. The <br>
      company class defines a constructor (__init__) and a method called employee, which initialize and <br>
      display details like pay rate, hours, and department. The Maneger class does not define its own constructor, <br>
      so it automatically inherits the one from company, allowing it to use the same attributes without rewriting <br>
      the code. This is a key benefit of inheritance—it promotes code reuse and organization. Although the Maneger <br>
      class defines its own method (maneger) to print the same information, it is essentially repeating what the <br>
      employee method already does in the parent class. Instead, the child class could have simply called the inherited <br>
      method to avoid duplication. This shows how inheritance allows subclasses to access and use the functionality of <br> 
      their parent classes, making code more efficient and maintainable.
    </p>

</div>

</body>
</html>
