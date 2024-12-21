document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const categorySelect = document.getElementById('category');
    const sortBySelect = document.getElementById('sort_by');
    const searchForm = document.getElementById('search-form');
    
    const auctionResults = document.getElementById('auction-results');
  
    if (!searchForm) {
        console.error('Form element not found');
        return;
    }
    
    searchForm.addEventListener('submit', function(event) {
      event.preventDefault();
    });
  
    searchInput.addEventListener('input', function() {
        fetchAuctions();
    });
  
    categorySelect.addEventListener('change', function() {
        fetchAuctions();
    });
    sortBySelect.addEventListener('change', function() {
      fetchAuctions();
      });
  
    function fetchAuctions() {
        const formData = new FormData(searchForm);
        const params = new URLSearchParams(formData).toString();
  
        fetch(`/auctions?${params}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(data => {
            auctionResults.innerHTML = data;
        })
        .catch(error => console.error('Error fetching auctions:', error));
    }
    fetchAuctions();
  });
  
  document.addEventListener('DOMContentLoaded', function() {
      const fileInput = document.getElementById('auction_image');
      const fileNameDisplay = document.querySelector('.file-name');
  
      fileInput.addEventListener('change', function() {
          if (fileInput.files.length > 0) {
              fileNameDisplay.textContent = fileInput.files[0].name;
          } else {
              fileNameDisplay.textContent = 'No file selected';
          }
      });
  });
  document.addEventListener('DOMContentLoaded', function() {
      const favouriteForm = document.getElementById('favourite-form');
  
      if (favouriteForm) {
          favouriteForm.addEventListener('submit', function(event) {
              event.preventDefault();
              const formData = new FormData(favouriteForm);
              const url = favouriteForm.action;
  
              fetch(url, {
                  method: 'POST',
                  body: formData,
                  headers: {
                      'X-Requested-With': 'XMLHttpRequest',
                      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                  }
              })
              .then(response => response.json())
              .then(data => {
                  if (data.success) {
                      const button = favouriteForm.querySelector('button');
                      const icon = button.querySelector('.material-icons');
  
                      if (data.favourited) {
                          button.classList.add('favourited');
                          icon.textContent = 'favorite';
                      } else {
                          button.classList.remove('favourited');
                          icon.textContent = 'favorite_border';
                      }
                  }
              })
              .catch(error => console.error('Error favouriting auction:', error));
          });
      }
  });
  
  
  document.querySelectorAll('.btn-close').forEach(button => {
      button.addEventListener('click', function () {
          this.parentElement.style.display = 'none';
      });
  });
  document.addEventListener('DOMContentLoaded', function() {
      const fileInput = document.getElementById('file-input');
      const fileNameSpan = document.querySelector('.file-name');
  
      fileInput.addEventListener('change', function(event) {
          const fileName = event.target.files[0] ? event.target.files[0].name : 'No file selected';
          fileNameSpan.textContent = fileName;
      });
  
      const cropModal = document.getElementById('crop-modal');
      const cropImage = document.getElementById('crop-image');
      const cropConfirmButton = document.getElementById('crop-confirm-button');
      const profileForm = document.getElementById('profile-form');
  
      let cropper;
  
      fileInput.addEventListener('change', function(event) {
          const file = event.target.files[0];
          if (file) {
              const reader = new FileReader();
              reader.onload = function(e) {
                  cropImage.src = e.target.result;
                  openModal();
                  if (cropper) {
                      cropper.destroy();
                  }
                  cropper = new Cropper(cropImage, {
                      aspectRatio: 1,
                      viewMode: 1,
                      autoCropArea: 1,
                      movable: false,
                      zoomable: false,
                      rotatable: false,
                      scalable: false,
                  });
              };
              reader.readAsDataURL(file);
          }
      });
  
      cropConfirmButton.addEventListener('click', function() {
          const canvas = cropper.getCroppedCanvas({
              width: 300,
              height: 300,
          });
          canvas.toBlob(function(blob) {
              const url = URL.createObjectURL(blob);
              const newFile = new File([blob], 'profile.png', { type: 'image/png' });
              const dataTransfer = new DataTransfer();
              dataTransfer.items.add(newFile);
              fileInput.files = dataTransfer.files;
              closeModal();
          });
      });
  
      profileForm.addEventListener('submit', function(event) {
          if (cropper) {
              event.preventDefault();
              const canvas = cropper.getCroppedCanvas({
                  width: 300,
                  height: 300,
              });
              canvas.toBlob(function(blob) {
                  const formData = new FormData(profileForm);
                  formData.append('file', blob, 'profile.png');
                  fetch(profileForm.action, {
                      method: 'POST',
                      body: formData,
                      headers: {
                          'X-Requested-With': 'XMLHttpRequest',
                          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                      }
                  })
                  .then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          profileForm.submit();
                      } else {
                          console.error('Error uploading image:', data.error);
                      }
                  })
                  .catch(error => console.error('Error uploading image:', error));
              });
          }
      });
  
      function openModal() {
          cropModal.style.display = 'flex';
      }
  
      function closeModal() {
          cropModal.style.display = 'none';
          if (cropper) {
              cropper.destroy();
              cropper = null;
          }
      }
  });
  
  document.addEventListener("DOMContentLoaded", function () {
    const auctionTimer = document.getElementById("auction-timer");
    const auctionData = document.getElementById("auction-data");
    const endDate = new Date(auctionData.dataset.enddate);
    const startDate = new Date(auctionData.dataset.startdate);
    let suspend = auctionData.dataset.suspend === "true";
    const pauseStart = auctionData.dataset.pausestart ? new Date(auctionData.dataset.pausestart) : null;

    let now = new Date();
    let remainingTime = Math.max(0, endDate - now);

    // Handle countdown to start time
    if (now < startDate) {
        let startTimeRemaining = startDate - now;

        const startTimerInterval = setInterval(() => {
            startTimeRemaining -= 1000;

            const startHours = Math.floor(startTimeRemaining / (1000 * 60 * 60));
            const startMinutes = Math.floor((startTimeRemaining % (1000 * 60 * 60)) / (1000 * 60));

            auctionTimer.textContent = `Auction starts in ${startHours}h ${startMinutes}m`;

            if (startTimeRemaining <= 0) {
                clearInterval(startTimerInterval);
                auctionTimer.textContent = "Auction started!";
                initializeAuctionTimer();
            }
        }, 1000);

        return;
    }

    // Adjust remaining time if auction is paused
    if (suspend && pauseStart) {
        const pausedDuration = now - pauseStart;
        remainingTime += pausedDuration;
    }

    let timerInterval = null;

    function updateTimerDisplay(time) {
        const hours = Math.floor(time / (1000 * 60 * 60));
        const minutes = Math.floor((time % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((time % (1000 * 60)) / 1000);

        auctionTimer.textContent = `${hours}h ${minutes}m ${seconds}s`;

        if (time <= 0) {
            clearInterval(timerInterval);
            auctionTimer.textContent = "Auction ended.";
            auctionTimer.classList.add("ended");
            auctionTimer.classList.remove("warning");
        } else if (time <= 15 * 60 * 1000) {
            auctionTimer.classList.add("warning");
            auctionTimer.classList.remove("ended");
        } else {
            auctionTimer.classList.remove("warning", "ended");
        }
    }

    function initializeAuctionTimer() {
        timerInterval = setInterval(() => {
            // Only decrement if the auction is not paused
            if (!suspend) {
                remainingTime -= 1000;
            }

            if (remainingTime <= 0) {
                clearInterval(timerInterval);
                auctionTimer.textContent = "Auction ended.";
            } else {
                updateTimerDisplay(remainingTime);
            }
        }, 1000);
    }

    // Event listener to handle pause and unpause
    document.addEventListener("auction:togglePause", function (event) {
        suspend = event.detail.suspend; // Update suspend status
        if (suspend) {
            // Record the current pause time
            auctionData.dataset.pausestart = new Date().toISOString();
        } else {
            // Adjust remaining time based on pause duration
            const pauseDuration = new Date() - new Date(auctionData.dataset.pausestart);
            remainingTime += pauseDuration;
            auctionData.dataset.pausestart = null; // Reset pause start
        }
    });

    if (now >= startDate) {
        initializeAuctionTimer();
    }
});



  
  document.addEventListener('DOMContentLoaded', function() {
    const filterSelect = document.getElementById('filter');
    const contentSection = document.getElementById('content-section');

    if (!filterSelect || !contentSection) {
        console.error('Required elements not found');
        return;
    }

    filterSelect.addEventListener('change', function() {
        fetchFilteredContent();
    });

    function fetchFilteredContent() {
        const filter = filterSelect.value;

        fetch(`/admin/users?filter=${filter}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.text();
        })
        .then(html => {
            contentSection.innerHTML = html;
        })
        .catch(error => console.error('Error fetching filtered content:', error));
    }

    // Fetch initial content
    fetchFilteredContent();
});

function closeModal() {
    document.getElementById('messageModal').style.display = 'none';
    
}
function closeModalcrop() {
    document.getElementById('crop-modal').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('messageModal')) {
        document.getElementById('messageModal').style.display = 'block';
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const bellButton = document.querySelector('.bell-button');
    const notificationMenu = document.getElementById('notification-menu');

    function toggleDropdown() {
        notificationMenu.classList.toggle('show');
    }

    bellButton.addEventListener('click', toggleDropdown);

    document.addEventListener('click', function (event) {
        if (!bellButton.contains(event.target) && !notificationMenu.contains(event.target)) {
            notificationMenu.classList.remove('show');
        }
    });
});
