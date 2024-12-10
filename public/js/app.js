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
                    const icon = button.querySelector('i');

                    if (data.favourited) {
                        button.classList.add('favourited');
                        icon.classList.remove('fa-heart-o');
                        icon.classList.add('fa-heart');
                    } else {
                        button.classList.remove('favourited');
                        icon.classList.remove('fa-heart');
                        icon.classList.add('fa-heart-o');
                    }                    
                    icon.offsetWidth; 
                }
                
            })
            .catch(error => console.error('Error:', error));
        });
    }
});

document.querySelectorAll('.btn-close').forEach(button => {
    button.addEventListener('click', function () {
        this.parentElement.style.display = 'none';
    });
});
