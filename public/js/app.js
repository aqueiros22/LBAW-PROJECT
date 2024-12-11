document.addEventListener('DOMContentLoaded', function () {
    const auctionData = document.getElementById('auction-data');
    const auctionEndDate = new Date(auctionData.getAttribute('data-enddate'));

    function updateTimer() {
        const now = new Date();
        const timeDifference = auctionEndDate - now;

        const timerElement = document.getElementById('auction-timer');

        if (timeDifference <= 0) {
            timerElement.innerHTML = 'Auction Ended';
            timerElement.classList.add('ended');  // Add 'ended' class when auction ends
            clearInterval(timerInterval); // Stop the timer once it's over
        } else {
            const hours = Math.floor(timeDifference / (1000 * 60 * 60));
            const minutes = Math.floor((timeDifference % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((timeDifference % (1000 * 60)) / 1000);

            timerElement.innerHTML = `${hours}h ${minutes}m ${seconds}s`;

            // Add a warning class if there are less than 5 minutes remaining
            if (timeDifference <= 5 * 60 * 1000) {
                timerElement.classList.add('warning');
            } else {
                timerElement.classList.remove('warning');
            }
        }
    }

    // Update timer every second
    const timerInterval = setInterval(updateTimer, 1000);
});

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