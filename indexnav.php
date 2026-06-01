





<!-- شريط الأدوات والاعلانات  -->

<nav class="nv" dir="rtl">
    <div class="nv1">

                <!-- القائمة الجانبية  -->


            <ul>
            <label >
            <input class="inb" type="checkbox">
            <div class=" toggle">

                <img src="ico/5.png" alt="egypt flag" width=100% height=100%>

            </div>    

            <div  class="slide">


                <ul>
                    <li><a onclick="
                    window.location.href='index.php';
                    ">
                     
                    <img src="ico/22.png" alt="egypt flag" width=100% height=100%></a></li>
 
                    <li><a onclick="
                    window.location.href='index1.php';
                    ">
                    <img src="ico/6.png" alt="egypt flag" width=100% height=100%> </a></li>

                    
                    <li><a onclick="
                    window.location.href='index2.php';
                    ">
                    <img src="ico/7.png" alt="egypt flag" width=100% height=100%> </a></li>
                    
                    
                    <li><a onclick="
                    window.location.href='index3.php';

                    ">
                    <img src="ico/8.png" alt="egypt flag" width=100% height=100%> </a></li>
                    
                    
                    <li><a onclick="
                    window.location.href='index4.php';

                    ">
                    <img src="ico/9.png" alt="egypt flag" width=100% height=100%> </a></li>




                </ul>

            </div >

    
        </label>



<!-- تنسيق القائمة الجانبية   -->

<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');



.slide{
    height: auto;
    text-align: right;
    font-size: 20px;
    font-style: bold;
    margin-top: 50px;
    transition: 0.5s ease;
    background-color: rgb(182, 221, 222);
    transform: translateX(190px);
    position: absolute;
    right: 0;
    

 }


.inb{

    display: none;
    visibility: hidden;

}

.toggle{
    margin-right: 10px;
    margin-top: 0px;
    width: 100px;
    height: 40px;
    background-color: rgb(182, 221, 222);
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    cursor: pointer;
    z-index: 1;
    border-radius: 20px;
    position: absolute;
    right: 0;

}



input:checked ~ .slide {
    transform: translateX(0);
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
    padding-right: 0;

}


</style>




<!-- القائمة المنسدلة  -->
                <li class="lll li1"><a onclick="window.location.href='temp/sch/sch.php' ">
                    <img class="img6" src="ico/24.png" alt="egypt flag" width=100% height=100%> </a>

                </li>


                <li class="li1"><a onclick="window.location.href='temp/help/help.php' ">
                    <img src="ico/23.png" alt="egypt flag" width=100% height=100%> </a>
                        
                </li>
   
                <li class="li1"><a onclick="window.location.href='temp/gace/gace.php' ">
                    <img src="ico/2.png" alt="egypt flag" width=100% height=100%> </a>
                        
                </li>




    </div>

    <div class="nv2">
        <!-- <img src="ico/51.png" alt="egypt flag" width=100% height=100%> </a> -->

    </div>


</nav>

<!-- تنسيق شريط الأدوات والإعلانات  -->

<style>

.nv{
    width: 100%;
    height: auto;
    display: flex;
}

.nv1{
    height: 60px;
    width: 49%;
    display: inline-block;
    margin-right: 20px;
    margin-left: 5px;
    display: flex;

}


.nv2{
    height: 60px;
    width: 49%;
    display: inline-block;
    margin-left: 5px;
    display: flex;

}

.ul1{
    width: 150px;
}



@media (max-width:1200px) { 
    .nv1{
        width: 100%;
        order: 2;
    }
    .nv2{
        margin-top: 10px;
        width: 100%;
        order: 1;

    }
    .nv{
        align-items: center;
        flex-wrap: wrap;

    }

}


</style>



<!-- تنسيق القائمة المنسدلة -->

<style>
    

.li1{
margin-top: 10px;
width: 20%;

}

ul{
    list-style: none;
    margin: 0;
    padding: 0;
    position: absolute;

}

ul li {
    width: 120px;
    height: 40px;
    background-color: rgb(182, 221, 222);
    font-size: 20px;
    float:right;
    margin: 5px;

}


ul li ul li{
    display: none;
}

ul li:hover ul li{
    display: block;
    transition: 0.5s ease-out;

}

.lll{
    margin-right: 120px;
}




.li1 :hover{
    margin-top: 10px;
    transition: 0.5s ease-out;
}

.toggle:hover{
margin-top: -10px;
transition: 0.5s ease-out;

 
}

</style>


<!-- جسم الصفحة  -->




