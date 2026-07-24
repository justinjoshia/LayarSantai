(function () {
    const mountNode = document.getElementById('wishlist-react');

    if (!mountNode || !window.React || !window.ReactDOM) {
        return;
    }

    const h = React.createElement;

    function showToast(message, type) {
        if (!window.bootstrap) {
            alert(message);
            return;
        }

        const toast = document.createElement('div');
        toast.className = 'toast align-items-center text-white bg-' + type + ' border-0 position-fixed';
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999;';
        toast.innerHTML = [
            '<div class="d-flex">',
            '<div class="toast-body">' + message + '</div>',
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>',
            '</div>'
        ].join('');

        document.body.appendChild(toast);

        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();

        toast.addEventListener('hidden.bs.toast', function () {
            toast.remove();
        });
    }

    function WishlistButton() {
        const [inWishlist, setInWishlist] = React.useState(mountNode.dataset.inWishlist === '1');
        const [loading, setLoading] = React.useState(false);
        const isLoggedIn = mountNode.dataset.loggedIn === '1';
        const toggleUrl = mountNode.dataset.toggleUrl;

        function handleClick() {
            if (!isLoggedIn) {
                alert('Please login to add films to your wishlist');
                return;
            }

            setLoading(true);

            fetch(toggleUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            })
                .then(function (response) {
                    return response.json();
                })
                .then(function (data) {
                    if (data.status === 'added') {
                        setInWishlist(true);
                        showToast('Added to wishlist!', 'success');
                    } else if (data.status === 'removed') {
                        setInWishlist(false);
                        showToast('Removed from wishlist', 'info');
                    } else {
                        alert(data.message || 'Failed to update wishlist');
                    }
                })
                .catch(function () {
                    alert('Error updating wishlist');
                })
                .finally(function () {
                    setLoading(false);
                });
        }

        const buttonClass = inWishlist ? 'btn btn-danger' : 'btn btn-outline-secondary';
        const label = loading
            ? 'Loading...'
            : (inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist');
        const iconClass = loading
            ? 'fas fa-spinner fa-spin me-2'
            : 'fas fa-heart me-2';

        return h(
            'button',
            {
                type: 'button',
                className: buttonClass,
                onClick: handleClick,
                disabled: loading
            },
            h('i', { className: iconClass }),
            label
        );
    }

    ReactDOM.createRoot(mountNode).render(h(WishlistButton));
})();
