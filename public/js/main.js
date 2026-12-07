const favorites = document.querySelectorAll('.favorite');

favorites.forEach(function (button) {

    button.addEventListener('click', function () {

        if (button.textContent === '♡') {

            button.textContent = '♥';

        } else {

            button.textContent = '♡';

        }

    });

});