jQuery(document).ready(function($) {
    $('#designer-select-image-button').on('click', function() {
        const side = $('#designer-select-image-button').data('side')
        // Trigger WordPress Media Library
        select_media(side)
        // preventDefault();
    });

    $('#designer-select-backImage-button').on('click', function() {
      const side = $('#designer-select-backImage-button').data('side')
      // Trigger WordPress Media Library
      select_media(side)
      // preventDefault();
  });

  $('.design_toggle_switchDiv input[type="checkbox"]').click(function(e) {
    $('.design_toggle_switchDiv input[type="checkbox"]').val(e.target.checked ? 1 : 0);
})

function select_media(side) {
  wp.media.editor.send.attachment = function(props, attachment) {
    // Insert the selected image URL into the post editor
    // wp.media.editor.insert('<img src="' + attachment.url + '" alt="' + attachment.alt + '">');
    console.log(attachment);
    getAttachmentURLWithoutDomain(attachment.id)
    .then((urlWithoutDomain) => {
        $('#custom-designer-'+side+'-img').attr('src',urlWithoutDomain)
        $('#custom-designer-'+side+'-input').val(urlWithoutDomain)
        $('html, body').animate({
            scrollTop: $("#custom-designer-"+side+"-img").offset().top
        });
    });
};
wp.media.editor.open();
return true;
}

function getAttachmentURLWithoutDomain(attachmentID) {
    const apiUrl = `${site_data.site_url}/wp-json/wp/v2/media/${attachmentID}`;
  
    return fetch(apiUrl)
      .then((response) => response.json())
      .then((data) => {
        if (data.source_url) {
          const urlWithoutDomain = new URL(data.source_url).pathname;
          return urlWithoutDomain;
        } else {
          return '';
        }
      })
      .catch((error) => {
        console.error('Error fetching attachment details:', error);
        return '';
      });
  }


  
});