// Handles search form submission and triggers auction fetching.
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
    
    // Sends an AJAX request to fetch auctions.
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
  
  // Handles file input for auction image and updates the file name display.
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

  // Handles adding or removing auctions from favourites.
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
  
  // Closes notification or modal when close button is clicked.
  document.querySelectorAll('.btn-close').forEach(button => {
      button.addEventListener('click', function () {
          this.parentElement.style.display = 'none';
      });
  });

  // Handles file input changes and cropping for profile image.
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
                      viewMode: 1,
                      autoCropArea: 1,
                      movable: true,
                      zoomable: true,
                      rotatable: true,
                      scalable: true,
                  });
              };
              reader.readAsDataURL(file);
          }
      });
  
      cropConfirmButton.addEventListener('click', function() {
          const canvas = cropper.getCroppedCanvas({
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
  
  // Handles auction timer countdown and updates UI.
  document.addEventListener("DOMContentLoaded", function () {
      const auctionTimer = document.getElementById("auction-timer");
      const auctionData = document.getElementById("auction-data");
      const endDate = new Date(auctionData.dataset.enddate);
      const suspend = auctionData.dataset.suspend === "true";
      const pauseStart = auctionData.dataset.pausestart ? new Date(auctionData.dataset.pausestart) : null;
  
      let remainingTime = Math.max(0, endDate - new Date());
  
      // Adjust remaining time if paused
      if (suspend && pauseStart) {
          const pausedDuration = new Date() - pauseStart;
          remainingTime += pausedDuration;
      }
  
      let timerInterval = null;
  
      function updateTimerDisplay(time) {
          const hours = Math.floor(time / (1000 * 60 * 60));
          const minutes = Math.floor((time % (1000 * 60 * 60)) / (1000 * 60));
          const seconds = Math.floor((time % (1000 * 60)) / 1000);
  
          auctionTimer.textContent = `${hours}h ${minutes}m ${seconds}s`;
  
          if (time <= 0) {
              auctionTimer.classList.add("ended");
              auctionTimer.classList.remove("warning");
          } else if (time <= 10 * 60 * 1000) {
              auctionTimer.classList.add("warning");
              auctionTimer.classList.remove("ended");
          } else {
              auctionTimer.classList.remove("warning", "ended");
          }
      }
  
      function startTimer() {
          if (remainingTime <= 0) {
              auctionTimer.textContent = "Auction ended.";
              auctionTimer.classList.add("ended");
              return;
          }
  
          timerInterval = setInterval(() => {
              remainingTime -= 1000;
              if (remainingTime <= 0) {
                  clearInterval(timerInterval);
                  auctionTimer.textContent = "Auction ended.";
                  auctionTimer.classList.add("ended");
              } else {
                  updateTimerDisplay(remainingTime);
              }
          }, 1000);
      }
  
      function pauseTimer() {
          if (timerInterval) {
              clearInterval(timerInterval);
              timerInterval = null;
          }
      }
  
      // Initial setup
      if (suspend) {
          pauseTimer();
          updateTimerDisplay(remainingTime);
      } else {
          startTimer();
      }
  
      // Pause and resume buttons
      document.querySelectorAll(".btn-warning, .btn-success").forEach((button) => {
          button.addEventListener("click", (event) => {
              const action = event.target.textContent.toLowerCase();
              if (action.includes("pause")) {
                  pauseTimer();
              } else if (action.includes("resume")) {
                  startTimer();
              }
          });
      });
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
    const messageModal = document.getElementById('messageModal');
    const messageModalLabel = document.getElementById('messageModalLabel');
    const messageModalBody = document.querySelector('#messageModal .modal-body');
    const togglePauseButton = document.getElementById('toggle-pause-button');

    function openModal() {
        messageModal.style.display = 'flex';
    }

    function closeModal() {
        messageModal.style.display = 'none';
    }

    // Function to handle the pause/resume auction action
    function handleTogglePause(event) {
        const form = document.getElementById('toggle-pause-form');
        const url = form.action;
        const formData = new FormData(form);

        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json().catch(() => {
            throw new Error('Invalid JSON response');
        }))
        .then(data => {
            if (data.success) {
                updateButton(data.action);
                messageModalLabel.textContent = 'Success';
                messageModalBody.innerHTML = `<p>Auction ${data.action} successfully.</p>`;
                openModal();
            } else {
                messageModalLabel.textContent = 'Error';
                messageModalBody.innerHTML = `<p>${data.error}</p>`;
                openModal();
            }
        })
        .catch(error => {
            messageModalLabel.textContent = 'Error';
            messageModalBody.innerHTML = `<p>An error occurred: ${error.message}</p>`;
            openModal();
            console.error(`Error ${form.id === 'pause-form' ? 'pausing' : 'resuming'} auction:`, error);
        });
    }

    // Function to update the pause/resume button's appearance and text based on action
    function updateButton(action) {
        if (action === 'paused') {
            togglePauseButton.textContent = 'Resume Auction';
            togglePauseButton.classList.remove('btn-warning');
            togglePauseButton.classList.add('btn-success');
        } else if (action === 'resumed') {
            togglePauseButton.textContent = 'Pause Auction';
            togglePauseButton.classList.remove('btn-success');
            togglePauseButton.classList.add('btn-warning');
        }
    }

    togglePauseButton.addEventListener('click', handleTogglePause);
});


document.addEventListener('DOMContentLoaded', function () {
    const bellButton = document.querySelector('.bell-button');
    const notificationMenu = document.getElementById('notification-menu');

    // Function to toggle the dropdown for notifications
    function toggleDropdown() {
        notificationMenu.classList.toggle('show');
    }

    bellButton.addEventListener('click', toggleDropdown);

    // Close the notification dropdown when clicking outside
    document.addEventListener('click', function (event) {
        if (!bellButton.contains(event.target) && !notificationMenu.contains(event.target)) {
            notificationMenu.classList.remove('show');
        }
    });
});
document.addEventListener('DOMContentLoaded', function () {
    const deleteButton = document.getElementById('deleteButton');
    const confirmationModal = document.getElementById('confirmationModal');
    const confirmDelete = document.getElementById('confirmDelete');
    const cancelDelete = document.getElementById('cancelDelete');
    const deleteForm = document.getElementById('deleteForm');

    deleteButton.addEventListener('click', function () {
        confirmationModal.style.display = 'flex';
    });

    confirmDelete.addEventListener('click', function () {
        deleteForm.submit();
    });

    cancelDelete.addEventListener('click', function () {
        confirmationModal.style.display = 'none';
    });
});