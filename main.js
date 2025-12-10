/*document.addEventListener("DOMContentLoaded", (event) => {
    gsap.registerPlugin(MotionPathPlugin,DrawSVGPlugin)
    // gsap code here!
   });
gsap.registerPlugin(MotionPathPlugin) */

document.querySelectorAll(".orb-container").forEach((orb, index) => {
    orb.addEventListener("click", () => {
        const pages = [
            "CALCULATOR/calculator.php",
            "ABOUT/about.php",
            "MODULE/module.php",
            "COMPONENTS/components.php"
        ];
        window.location.href = pages[index];
    });
});

