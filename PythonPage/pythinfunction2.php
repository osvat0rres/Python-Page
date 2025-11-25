<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Main Page</title>
  <link rel="stylesheet" href="pythonfunctions2.css">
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
            <a href="pythonfunctions.php">Cheet Sheet</a>
            <a href="pythinfunction2.php">Cheet Sheet 2</a>
          </div>
        </div>
      </div>
    </div>
  </div>


<!-- Main context of tha page -->
<div class="main" style="background-color: aliceblue; margin-left:15%;margin-right: 5%;padding-bottom: 5%;margin-bottom: 10%;">

  <h1>Python Cheat Sheet</h1>


      <!-- Classes -->
      <ul>
        <li>Classes</li>
      </ul>

  <div class="if-example" style="background-color:#d3d3d3;">
      <pre>    
        class <name>:
    age = 80; #Class Object Attribute
    def __init__(self,a):
        self.a = a  #object attribute
        
    def get_class_name(cls):
        return cls.__name__
        
    #inheritence
        
    class Person:
        def __init__(self,name,age):
            self.name = name
            self.name = age
            
    # The super fucntion is used to access methods and properties of a parent (or subclass). It allows you to reuses
    # and extend the functionality of the parent class without directly refering its name
    class Employee(Person):
        def __init__(self, name, age, staff_num):
            super().__init__(name, age)
            self.staff_num = staff_num
            
            
    # multiple inheritance 
    class A: pass
    class B: pass
    class C(A,B): pass
    </pre>
  </div>


      <!-- Inheritance -->
      <ul>
        <li>Inheritance</li>
      </ul>

  <div class="if-example" style="background-color:#d3d3d3;">
      <pre>    
        class Person:
    def __init__(self, name, age):
        self.name = name
        self.age = age


    class Employee(Person):
        def __init__(self, name, age, num):
            super().__init__(name, age)
            self.num = num


    # Multiple inheritance example
    class Work(Person, Employee):
        def __init__(self, name, age, num, role):
            # You can call one of the parent constructors explicitly
            # Since Employee already calls Person via super(), we’ll just use Employee’s constructor
            Employee.__init__(self, name, age, num)
            self.role = role

        def display_info(self):
            print(f"Name: {self.name}")
            print(f"Age: {self.age}")
            print(f"Employee Number: {self.num}")
            print(f"Role: {self.role}")


    # Example usage
    w = Work("Alice", 30, 1234, "Software Engineer")
    w.display_info()

      </pre>
  </div>

        <!-- Exeptions -->
      <ul>
        <li>Execptions</li>
      </ul>
      <p>
       An exception occurs when Python encounters an unexpected problem during execution. The code may be <br>
       syntactically correct, but if something unusual happens at runtime (like dividing by zero or accessing <br>
       an invalid index), Python raises an exception that stops the program unless it is handled.
      </p>

  <div class="if-example" style="background-color:#d3d3d3;">
      <pre>    
    #types of exemptiosns
    # NameError, TypeErro, ValueError, ZeroDivisionError, IndexError
    # KeyError, FileNotFounfError much more


    try:
        5/0
    except ZeroDivisionError:
        print("No devision by zero")
        
        
    while True:
        try:
            x = int(input('Enter your age: '))
        except ValueError:
            print("This is an invalid number")
        else:
            print("carry on")
            break
        
    #raising excaption

    try:
        raise KeyboardInterrupt
    except:
        print("OPPS!")
    finally:
        print("All done")
    
      </pre>
  </div>

    <!-- Files -->
      <ul>
        <li>Files</li>
      </ul>

  <div class="if-example" style="background-color:#d3d3d3;">
      <pre>    
        
    < str/bytes > = < file >.readline() #Returns a line 
    < list > = < file >.readlines()  #Retunrs a list of lines

    < file >.write(str/bytes) # Write a string or bytes objects
    < file >.writelines(< list >) #write a list of strings or bytes objects


    # read text from a file

    def read_file(filename):
        with open(filename, encoding="utf-8") as file:
            return file.readlines() # or read()
        
    for lines in read_file(filename):
        print(line)
        

    # write Text to a file

    def write_to_file(filename, text):
        with open(filename, 'w', encoding="utf-8") as file:
            file.write(text)
            

    #append to a file
    def append_to_file(filename,text):
        with open(filename, 'a',encoding="utf-8") as file:
            file.write(text)
      </pre>
  </div>

    <!-- Collection Moduel-->
      <ul>
        <li>Collection libary</li>
      </ul>
      <p>
      The collections module is a built-in Python library that provides specialized container data types. These are <br>
      alternatives to Python’s standard types like lists, tuples, and dictionaries, and they are designed to make <br>
      certain tasks faster, easier, and more readable.
      </p>
  <div class="if-example" style="background-color:#d3d3d3;">
      <pre>    
    from collections import Counter

    nums = [1,2,3,3,4,1,2,4,5]

    count = Counter(nums)

    print(count) #Counter({1: 2, 2: 2, 3: 2, 4: 2, 5: 1})
    print(count.most_common(2)) #[(1,2),(2,2)]
    print(count[1]) #2    
      </pre>
  </div>

    <!-- Libaries -->
      <ul>
        <li>Libaries</li>
      </ul>
      <p>
        Libraries are collections of pre-written code designed to perform specific tasks, making development <br>
        faster and easier. They include built-in functions, components, and classes that developers can use  <br>
        instead of creating everything from scratch. By providing ready-made solutions, libraries help save <br>
        time, reduce effort, and improve the efficiency and consistency of software development. Here are just <br>
        some of the Libaries that python has.
    </p>
  <div class="if-example" style="background-color:#d3d3d3;">
      <pre>  
    #This module is used for reading and writing in csv format(comma separated value)  
    import csv

    #Read rows from csv file
    def read_cvd(filname):
        with open(filname,encoding="utf-8") as file:
            return csv.reader(file, delimiter=";")
        

    #write rows to file cvs file

    def write_to_cvs(filename,rows):
        with open(filename, "w", encoding="utf-8") as file:
            write = csv.writer(file, delimiter=";")
            write.writerows(rows)
            
    ##########################################################

    #This moduel is uses to work with JSON (JavaScript Object Notation) data
    import json
    
    < str > = json.dumps(< object >, ensure_ascii=True, indent = None)
    < object > = json.loads(< str >)
    
    #read Object From Json file
    
    def read_json(filename):
        with open(filename,encoding="utf-8") as file:
            return json.load(file)
        
        
    # write Object to JSON file
    def write_to_json(filename, an_object):
        with open(filename, "w", encoding="utf-8") as file:
            json.dump(an_object, file, ensure_ascii=False, indent=2)


    ############################################################

    #This module is use to convert an object in to a byte stream that can be save to a file. 
    import pickle

    < bytes > = pickle.dumps(< object >)
    < object > pickle.loads(< bytes >)

    # read Object from a file

    def read_pickle_file(filename):
        with open(filename, 'rb') as file:
            return pickle.load(file)
        
    #write object to file

    def write_pickle(filename,an_object):
        with open(filename, "wb") as file:
            pickle.dump(an_object,file)
      </pre>
  </div>

    <!-- Import -->
      <ul>
        <li>Import</li>
      </ul>
      <p>
        The import key word is use to bring external modules or Libaries to the another python file <br>
        so things like fucntion and classes can be access. 
      </p>
  <div class="if-example" style="background-color:#d3d3d3;">
      <pre>    
    import <module_name>
    from <modules_name> import <functions_name>
    import <module_name> as m
    from <modules_name> import <function_name> as m_function
    from <modules_name> import *

    if __name__ == '__main__':
        main()
    
      </pre>
  </div>

    <!-- Profile-->
      <ul>
        <li>Profiles</li>
      </ul>

  <div class="if-example" style="background-color:#d3d3d3;">
      <pre>    
    # time libary
    from time import time

    start_time = time() # start time in seconds 

    duration = time() - start_time

    # math libary
    from math import e, pi
    from math import cos,acos,sin,asin, tan, atan, degree, radians
    from math import log, log10, log2
    from math import inf, nan, isinf, isnan

    #statistics
    from statistics import mean, median, variance, pvariance, pstdev


    #random 
    from random import random, randint, choice, shuffle
    random() # random float from 0 to 1
    randint(1,100) # random int form 1 to 100
    randomList = choice([1,2,3,4]) # choose a random elemnt from list
    shuffle([1,2,3,4]) #shuffle a list




      </pre>
  </div>

      <!-- <span class="highlight-word">len</span>('python') #6 -->
</body>
</html>


