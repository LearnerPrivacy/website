"use strict";

function initFilp() {
  $(document).on('click', '#flip-to-podcast, #flip-to-articles', function (e) {
    e.preventDefault();
    e.stopPropagation();
    e.stopImmediatePropagation();
    $('.flip-container').toggleClass('flip-it');
    return false;
  });
}