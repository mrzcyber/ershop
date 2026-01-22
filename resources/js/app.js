import './bootstrap';


const els = document.querySelectorAll(
    ".image1,.image2,.codesk1,.codesk2"
)

const io = new IntersectionObserver((entries)=>{
    entries.forEach((entry)=>{
        if(entry.isIntersecting){
            entry.target.classList.add("fade")
        }
    })
},{threshold:0.2,
    rootMargin:"0px 0px -10% 0px"
})

els.forEach(el => io.observe(el))