function myFunction() {
    var x = document.getElementById("showpass");
    if (x.type === "password") {
      x.type = "text";
    } else {
      x.type = "password";
    }
    console.log('success');
}

function myFunction2() {
  var x = document.getElementById("showpass2");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}

function myFunction3() {
  var x = document.getElementById("showpass3");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}



function matchOptions(maxN) {
  const episodeInput = document.getElementById('floatingNumber');
  const watchStatusSelect = document.getElementById('floatingSelect');

  maxEpisode = parseInt(maxN, 10);
  console.log("Current Episode:", episodeInput.value);
  console.log("Current Selected:", watchStatusSelect.value);
  console.log("Max Episode:", maxEpisode);
  // Check if the inputted episode number is equal to the max episode number
  if (parseInt(episodeInput.value, 10) === maxEpisode) {
      // Remove selected attribute from all options
      for (let i = 0; i < options.length; i++) {
          options[i].removeAttribute('selected');
      }
      // Add selected attribute to the 'Completed' option
      for (let i = 0; i < options.length; i++) {
          if (options[i].value === 'Completed') {
              options[i].setAttribute('selected', 'selected');
          }
      }
      // Also set the value to 'Completed' to ensure proper selection
      watchStatusSelect.value = 'Completed';
      }
  }

  console.log('test');

function tabControl () {
  const x = document.getElementsByClassName('tab-pane');
  console.log('test');
  if (x.classList.contains('active')) {
    x.item.classList.add('d-flex');
    x.item.classList.add('flex-wrap');
    x.item.classList.add('justify-content-center');
  }
}