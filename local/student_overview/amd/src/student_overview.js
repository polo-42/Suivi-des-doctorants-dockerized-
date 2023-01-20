const student1 = document.getElementById("std1");
student1.addEventListener("click", function (){
    if (document.getElementById("drawer-std1").className === "hide"){
        document.getElementById("drawer-std1").classList.remove("hide");
        document.getElementById("drawer-close-std1").classList.add("hide");
    }
    else {
        document.getElementById("drawer-std1").classList.add("hide");
        document.getElementById("drawer-close-std1").classList.remove("hide");
    }
})