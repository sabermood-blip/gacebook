


<?php

include 'header.php';

?>


<?php

include 'indexnav.php';

?>

<?php

include 'include/connect.php';

?>
 





<!-- جسم الصفحة  -->


<main Id="mn"  dir="rtl">

<div class="main">

        <form class="fr" action="index1.php" method="post" enctype="multipart/form-data">

   
            <label class="lb lb1" for="akh">اختر تبويب معين</label>
            <select class="sl" name="akhbar" id="akh">

                <option class="op" value="1">قرارات مثبتة</option>
                <option class="op" value="2">قرارت الامتحانات</option>
                <option class="op" value="3">قرارات المسابقات</option>
                <option class="op" value="4">قرارات الترقية</option>
                <option class="op" value="5">قرارات المعلمين</option>

            </select>

            <label class="lb lb2" for="akh2">اختر عنوان القرار </label>
            <select class="sl" name="akhbar" id="akh2">

                <option class="op" value="1">تنظيم الدراسة  </option>
                <option class="op" value="2">امتحانات الثانوية </option>
                <option class="op" value="3">تأمين اللجان </option>
                <option class="op" value="4">المنحة الأوربية </option>
                <option class="op" value="5">سياسات الوزارة </option>

            </select>
                    <button class="bt" type="submit" name="upload">عرض القرار</button>
                
                </form>

            </div>


        <div id="bd1">

        <!-- بداية الفورم -->
        <h2>القرارات المثبتة</h2>
        
        <!-- <h1> <img class="imag" src="ico/6.png" alt="egypt flag" width=25% height=100% > </h1> -->

            
        </div>

</main>



<!-- تنسيق جسم الصفحة  -->

<style>

#mn{
    width: 100%;
    height: auto;
    margin-top: 10px;
    align-items: center;

}

#bd1{
    background-color: rgb(233, 166, 176);
    width: 99%;
    height: auto;
    text-align:center;
    padding: 10px;
    margin-right: 10px;
    margin-top: 10px;

}

.imag{
    margin-top: 10px;
}

@media (max-width:900px) { 
    #mn{
        align-items: center;
        flex-wrap: wrap;
        margin-top: 20px;

    }

    #bd1{
        margin-right: 0px;
    }

}



</style>




<!-- تنسيق الفورم  -->


<style>

.main{
    width: 98%;
    height: auto;
    background-color: rgb(182, 221, 222);
    border-radius: 10px;
    margin: auto;
    box-shadow: #2f41b3 5px 0px 10px;
    text-align: center;
}


.sl{
    width: 25%;
    padding: 10px;
    height: 50px;
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-top: 10px;
}

.bt {
    background-color: rgb(60, 150, 37);
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: large;
    font-weight: bold;

}

.lb{
    background-color: rgb(19, 18, 118);
    color: white;
    width: 15%;
    height: 50px;
    font-size: 20px;
    font-weight: bolder;
    margin-top: 0px;
 }   

.lbn{
    background-color: rgb(60, 150, 37);
    color: white;
    font-size: large;
    font-weight: bold;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    display: inline-block;
    margin-top: 10px;
}



@media (max-width:900px) { 
    .main{
        width: 100%;        
    }
.lb{
    width: 50%;
    margin-top: 10px;

}

.sl{
    width: 95%;
    margin: 10px;
   
}

.bt{
    margin: 10px;
}


}

</style>





 <!-- تذييل الصفحة  -->

<?php

include 'footer.php';

?>


