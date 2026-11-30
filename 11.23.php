<?php
include ('classroom-data.php');


function generateStudents(){
    $n=rand(10,15);

    $lname_len=count(DATA['lastnames']);
    $fname_len=count(DATA['firstnames']['women']);
    $mname_len=count(DATA['firstnames']['men']);

    for ($i=0; $i < $n; $i++) {
        $students=[
            "lname"=> "",
            "gender"=>rand(0,1),
            "fname"=>""
        ];

        $students["lname"]=DATA['lastnames'][rand(0,$lname_len-1)];

        if ($students["gender"]==0) {
            $students["fname"]=DATA['firstnames']['women'][rand(0,$fname_len-1)];
        }
        else {
            $students["fname"]=DATA['firstnames']['men'][rand(0,$mname_len-1)];
        }
    }


    // classes[name=>[students]]
    return $students;
}

function generateClasses(){


/*     $class_number=count(DATA['classes']);
   for ($i=0; $i < $class_number; $i++) { 
        $classes=[
            DATA['classes'][$i],
            generateStudents($n)
        ];
    }
*/
    $result=[];
    foreach (DATA['classes'] as $class) {
        $result[$class]=generateStudents();
        
    }
    return $result;


}
$classes=generateClasses();
var_dump($classes);




foreach ($classes as $student) {
    for ($i=0; $i < 5; $i++) {
        
        for ($j=0; $j < rand(5,8); $j++) { 
            $student[DATA['subjects'][$i]]=rand(1,5);

            
        }   
    }
}





?>




<?php foreach ($classes as $className => $students): ?>

<h2><?= $className ?></h2>

<ul>
    <?php foreach ($students as $student): ?>
        <li>
            <?= htmlspecialchars($student['fname'] . " " . $student['lname']) ?>
        </li>
    <?php endforeach; ?>
</ul>

<?php endforeach; ?>

