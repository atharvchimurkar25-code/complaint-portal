</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<script>
function toggleTheme(){
  document.body.classList.toggle("dark-mode");

  // save mode
  if(document.body.classList.contains("dark-mode")){
    localStorage.setItem("theme","dark");
  }else{
    localStorage.setItem("theme","light");
  }
}

// load theme
window.onload = function(){
  if(localStorage.getItem("theme") === "dark"){
    document.body.classList.add("dark-mode");
  }
}
</script>