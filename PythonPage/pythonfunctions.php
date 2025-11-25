<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Main Page</title>
  <link rel="stylesheet" href="pythonfunctions.css">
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
    <p>
  This webpage is designed to serve as a comprehensive Python cheat sheet, providing a quick and organized reference  <br>
  for many of the most commonly used Python features. It is especially useful for beginners, students, or anyone who <br>
  wants to refresh their knowledge of Python’s built-in functions and core concepts.
    </p>


      <!-- basic fucntion -->
      <ul>
        <li>Basics function</li>
      </ul>

  <div class="if-example" style="background-color:#d3d3d3;">
      <pre>    
         
    # return the number of items in an object

    <span class="highlight-word">len</span>('python') #6

    len('python') # 6

    # strip method removes all leading and trailing in whitespace
    '  I like coding' .strip( )

    # Removes the letter 'n' in the word
    "Python".strip("n")

    # split a string into a list
    "codig languages include python and C++".split() #['code','langauges','include', 'python', 'and', 'C++']

    # replace teh first item with the second
    "I love python".replace('love', 'detest')

    #check if a string starts with a specified prefix
    "Need to code more".startswith("Need") #true

    #What position is teh index in 
    "Python".index("t") # 2

    #converts all lowercase character in a string to uppercase
    "computer science".upper()  #COMPUTER SCIENCE

    #converts all uppercase characters in a string to lowercase
    "COMPUTER SCIENCE".lower() #computer science 

    #capitalize the first letter of the world
    "i'm taking a computer science class".capitalize() #I'm taking a computer...

    #locate the first occurrence of a specified subtring
    'Hi there'.find("t") # return the index of where it is

    #count the number of occurences of a specified value in a list
    "Bye there".count('e') # the outout will be 2


    </pre>
  </div>

      <!-- This is for the dictionary -->

        <ul>
          <li>Dictionaries</li>
        </ul>


    <div class="if-example" style="background-color:#d3d3d3;">
      <pre>    
    dictionary = {"name": "Alice",
                    "Age": 21,
                    "Graduated" : False}

      dictionary["name"] #Alice
      len(dictionary) #3
      list(dictionary.keys()) #['name','age', 'Graduated']
      list(dictionary.values()) #['Alice',21,False]
      list(dictionary.items()) #[('name','Alice'),("Age",21),("Graduated",False)]

      dictionary["Major"] = "Computer Science" #{'name': 'Alice', 'age':21, 'Graduated': False, 'major': 'Computer Science'}

      dictionary.get("age") # 21 --> if key does not exits returns None

      #delete the value
      del dictionary['name']
      dictionary('name', None)

      dictionary.update({'GPA', 3.3}) #{'name','Alice': 'Age',21:'Graduated', Flase: "GPA",3.3}
      #Removes item from dictionary
      new_dictionary = dictionary.pop("GPA")


      #Dictionary Comprehension
      {key: value for key, value in new_dictionary.item() if key == "age" or key == 'name'}
      #{'name': 'Alice', 'age': 21}
      </pre>
    </div>

        <!-- This is for the list -->
        <ul>
          <li>List</li>
        </ul>


        <div class="if-example" style="background-color:#d3d3d3;">
          <pre>                  
                      
      myList = [1,2,'3',True]

      len(myList) #4
      myList.index(1) #0
      myList.count(1) # This will count how many times 1 appears

      myList[3] #True
      myList[1:] #[2,'3',True]
      myList[:1] #[1]
      myList[-1] #True
      myList[::1] #[1,2,3,True]
      myList[::-1] #[True,'3',2,1]
      myList[0:3:2] #[1,'3']

      myList * 2 #it doubles the list [1,2,'3',True,1,2,'3',True]

      myList + [100] # it adds the 100 to the end

      myList.append(100) #Adds only one element to the list [1,2,'3',True,100]

      myList.extend([100,200]) #adds elements at the end of the list [1,2,'3',True,100,200]
      myList.insert(2,'!') #[1,2,!,'3',True,100,200]

      ' '.join(['Hello','there']) # 'Hello there' join elements using string as separators

      #copy a list

      list1 = [1,2,3]
      list2 = list1.copy()
      list3 = list1[:]

      #remove from a list
      [1,2,3].pop() #3 --> return the last element of the list

      [1,2,3].pop(1) # 2 --> returns the index corresponding to the position

      [1,2,3].remove(2) # [1,3] removes the number on the position of the index 2 
      [1,2,3].clear() #clears all elements in tge list 


      #ordering
      [1,3,4,2].sort() # changes the list to [1,2,3,4]
      [1,2,3,4].reverse() # [4,3,2,1]
      sorted([1,4,2,3]) #[1,2,3.4] crates new list

      #List operations
      min([1,2,3,4,5]) #1 -- > returns the min value of the list
      max([1,2,3,4,5]) #5 --> returns the maximun value of the list
      sum([1,2,3,4,5]) #15 --> returns the sum of all the values
 
          </pre>
        </div>

            <!-- This is for list Comprehension -->
        <ul>
          <li>List Comprehension</li>
        </ul>

        <p>
          List comprehension is a concise way to create new lists by transforming or filtering items from an existing<br>
          iterable, making code shorter, clearer, and more efficient.
        </p>


        <div class="if-example" style="background-color:#d3d3d3;">
          <pre>                  

      #list [<action> for <item> in <iterarion> if <some condition>]
      a = [i for i in 'hello']  #["h","e","l","l","o"]
      b = [i*2 for i in [1,2,3]] # [2,4,6]
      c  = [i for i in range(1,10) if i % 2 == 0] #[0,2,4,6,8]


      <list> = [i + 1 for i in range(10)]. # [1,2,3,..,10]
      <set> = {i for i in range(10) if i > 5} # {6,7,8,9}
      <dict> = {i : i*2 for i in range(10)} #{0:0, 1 : 2,...,9 : 18}


      output [i+j for in in range(3) for j in range(3)]# [0,1,2,1,2,3,2,3,4]

      #The same as
      output = [ ]

      for i in range(3):
          for j in range(3):
              output.append(i+j)

          </pre>
        </div>



            <!-- This is for the the loops -->
        <ul>
          <li>Loops</li>
        </ul>

        <div class="if-example" style="background-color:#d3d3d3;">
          <pre>                           
      mylist = [1,2,3]
      mytuple = (1,2,3)
      mylist2 = [(1,2),(3,4),(5,6)]
      mydict = {'a': 1, 'b' : 2, 'c' : 3}

      for num in mylist:
          print(num) # 1 2 3

      for num in mytuple:
          print(num) # 1,2,3
          
      for num in mylist2:
          print(num) # (1,2) (3,4) (5,6)
          
      for num in 1,2,3:
          print(num) #1,2,3
          
      for  key, value in mydict.items():
          print(key) # 'a','b','c'
          print(value) # 1,2,3
          
      while <condition is true>
          # action
          if <condition that evaluates to boolen>:
              break # break out of the loop 
          if <condition that evaluates to boolen>:
              continue # continues to the next line of code
          </pre>
        </div>

           <!-- Strings -->
        <ul>
          <li>Strings</li>
        </ul>

        <div class="if-example" style="background-color:#d3d3d3;">
          <pre>                           
            type("Helooo") # str
        "\n" # new line
        "\t" # adds a tab


        # slicing format [ start : end : step]
        name = "Python"

        name[4] # o
        name[:] # Python
        name[1:] # ython
        name[:1] # P
        name[-1] # n 
        name[::1] # Python
        name[::-1] # nohtyP
        name[0:10:2] # Pto

          </pre>
        </div>

           <!-- Tuples -->
        <ul>
          <li>Tuples</li>
        </ul>

        <div class="if-example" style="background-color:#d3d3d3;">
          <pre>                           
        my_tuple = ('apple','grapes','mango','grapes')

        len(my_tuple) #4
        my_tuple[2]  # Mango
        my_tuple[-1] # 'grapes'

        my_tuple.index('apple') #0
        my_tuple.count("grapes") #2

        list(zip([1,2,3],[4,5,6])) #[(1,4),(2,5),(3,6)]

          </pre>
        </div>
        
           <!-- Sets  -->
        <ul>
          <li>Sets</li>
        </ul>

        <div class="if-example" style="background-color:#d3d3d3;">
          <pre>                           
      mySet = set()
      mySet.add(1) #{1}
      mySet.add(100) #{1,100}
      mySet.add(100) #{1,100} --> no duplicates

      new_list = [1,1,2,2,2,3,4,5,6]
      set(new_list)  #{1,2,3,4,5,6}

      new_list.remove(100) # it will raise an error
      new_list.clear() # { }
      new_set = {1,2,3}.copy() #{1,2,3}

      set1 = {1,2,3}
      set2 = {4,3,5}

      set3 = set1.union(set2) #{1,2,3,4,5}
      set4 = set1.intersection(set2) #{3}
      set5 = set1.difference(set2) #{1,2}
      set6 = set1.symmetric_difference(set2) #{1,2,4,5}

      set1.issuperset(set2) #False
      set1.issubset(set1) #True
      set1.isdisjoint(set2) #False --> return True if two sets have a null intersection


          </pre>
        </div>

           <!-- Numbers -->
        <ul>
          <li>Numbers</li>
        </ul>

        <div class="if-example" style="background-color:#d3d3d3;">
          <pre>                           
      type (1) # int 
      type(-10) #int 
      type(0) #int
      type(0.0) #int 
      type(2.2) # float
      type(4E2) # float - 4*10 to the power of 2


      #Arithmetric 
      10 + 3 # 13
      10 - 3 # 7
      10 * 3 # 30
      10 ** 3 # 1000
      10 / 3 # 3.333
      10 // 3 # 3 floor division - no decimal and return an it
      10 % 3 # module operator - return thge remiander. Good fro deciding if even or odd

      pow(5,2) # 25 --> like doing 5 **2
      abs(-5) # abs returns the absolute value of the number (in this case 5)
      round(5.46) # 5.46 --> round the n digit
      round(5.486, 2) # 5.49 
      bin(512) # '0b100000000' --> binary format
      hex(512) #'0x200' --> hexadescimals format

      # convert string to number
      age = input("How old are you")
      age = int(age)

      pi = input("What is the value of pi? ")
      pi = float(pi)
          </pre>
        </div>

            <!-- String formation -->
        <ul>
          <li>String formation</li>
        </ul>

        <div class="if-example" style="background-color:#d3d3d3;">
          <pre>        
      name1 = "Chris"
      name2 = "Jacob"


      print(f"The names are {name1} and { name2}") #The names are Chris and Jacob 

      print("The name are {} and {}".format(name1,name2)) # The names are Chris and Jacob 

      print("The names are %s and %s"%(name1,name2)) # The names are Chris and Jacob
      #You can also used %d, %f, %r for integers, floats and string
                   
          </pre>
        </div>


            <!-- Range -->
        <ul>
          <li>Range</li>
        </ul>

        <p>
          The range fucntion is used to generate a sequence of numbers. Most commonly uses in foor loops.
        </p>

        <div class="if-example" style="background-color:#d3d3d3;">
          <pre>        
                
      #start (optional): The starting number of sequence. default is 0
      #stop (required): The number at wich the sequence stops (exclusive)
      #step (optional): the difference between each number in the sequence. Default to 1
      range(start, stop, step)


      for i in range(5):
          print(i)

      #output: 0,1,2,3,4

      for i in range(1,10,2):
          print(i)
      #output: 1,3,5,7,9

      for i in range(10,0,-2):
          print(i)
          
      #output: 10,8,6,4,2

      #enumerate
      for index, letter in enumerate("hello"):
          print(f"{index},{letter}") 

      #output:
      # 0,h
      # 1,e
      # 2,l
      # 3,l
      # 4,o        
          </pre>
        </div>

        <!-- This is for operations 2 -->
           <ul>
          <li>Operations continue</li>
        </ul>

        <div class="if-example" style="background-color:#d3d3d3;">
          <pre>        
              
      ==  #equal value
      != #not equal
      > # greater than
      < # less than
      >= #grater then or equal 
      <= # less then or equal too 

      < element > is < element >

      if <condition that evaluates to boolean>:
              #perform action 
      elif <condition that evaluates to boolean>:
              #perform action
      else:
              #perform action
        
             
          </pre>
        </div>

</body>
</html>


