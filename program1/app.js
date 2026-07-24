let images=[
    "./assets/image1.avif",
    "./assets/image2.avif",
    "./assets/image3.avif"
];
let index=0;
let slide=document.getElementById("slide_show");

let changeimage=()=>
{
    index++;
    if(index >=images.length)
    {
        index=0;
    }
slide.src =images[index];

}
setInterval(changeimage,2000);