document.addEventListener('DOMContentLoaded', function() {
console.log('run js');

// function updateTshirtImage(imageURL){
//     let canvas = new fabric.Canvas('tshirt-canvas');
//     console.log(imageURL);
//     console.log(canvas);
//     let fab = fabric.Image.fromURL(imageURL, function(img) {                   
//         img.scaleToHeight(280);
//         img.scaleToWidth(280); 
//         canvas.centerObject(img);
//         canvas.add(img);
//         canvas.renderAll();
//     });
//     console.log(fab);
// }
let canvasSide = 'front';
let canvasFrontSide = new fabric.Canvas('tshirt-canvas-front');
let canvasBackSide = new fabric.Canvas('tshirt-canvas-back');

    $(".change_sides").click(function(e) {
        var side = $(this).data("side")
		$(".change_sides").removeClass('active')
		$(this).addClass('active')
        if(side == "front"){
            canvasSide = "front"
            $("#tshirt-div-back").attr('data-type','disable');
            $("#tshirt-div").attr('data-type','enable');
        }
        else if(side == "back"){
            canvasSide = "back"
            $("#tshirt-div-back").attr('data-type','enable');
            $("#tshirt-div").attr('data-type','disable');
        }
        
    })
    
// Update the TShirt color according to the selected color by the user
$(".color-preview").click(function(e){
    // var canvas1 = new fabric.Canvas('fabric');
    var color = $(this).css("background-color");
    $(".designer-tshirt-div").css({
        'background-color': color
    });
});

$('#tshirt-design').change(function(e){
    console.log('design change');
    updateTshirtImage(e.target.value);
    
    });

    // When the user clicks on upload a custom picture
$('#tshirt-custompicture').change(function(e){
        let canvas = canvasFrontSide
    if(canvasSide !== 'front'){
        canvas = canvasBackSide;
    }
    
    var reader = new FileReader();
    
    reader.onload = function (event){
        var imgObj = new Image();
        imgObj.src = event.target.result;

        // When the picture loads, create the image in Fabric.js
        imgObj.onload = function () {
            var img = new fabric.Image(imgObj);

            img.scaleToHeight(300);
            img.scaleToWidth(300); 
            canvas.centerObject(img);
            canvas.add(img);
            canvas.renderAll();
        };
    };

    // If the user selected a picture, load it
    if(e.target.files[0]){
        reader.readAsDataURL(e.target.files[0]);
    }
	$('#tshirt-custompicture').val('');
});

$(document).on('keydown', function(event) {
    let canvas = canvasFrontSide
    if(canvasSide !== 'front'){
        canvas = canvasBackSide;
    }
    // Check if the delete key (keyCode 46) is pressed
    // let canvas = new fabric.Canvas('tshirt-canvas-'+canvasSide);
    if (event.keyCode === 46) {
        var activeObject = canvas.getActiveObject();
        if (activeObject) {
            canvas.remove(activeObject);
        }
    }
});

$('#captureButton').on('click', async function() {

	canvasFrontSide.discardActiveObject();
    canvasFrontSide.renderAll();
    canvasBackSide.discardActiveObject();
    canvasBackSide.renderAll();

      $('#drawingArea').addClass('deSelect');
	$('#drawingArea').addClass('deSelect');
    $('#loadingBtn').show();
    $('#captureButton').hide();
    if(canvasSide == "back"){
        var containersBack = document.getElementById('tshirt-div-back');
        await captureDataCopy(containersBack, canvasSide)

            canvasSide = "front"

            // side change
            $("#tshirt-div-back").attr('data-type','disable');
            $("#tshirt-div").attr('data-type','enable');
            var containersFront = document.getElementById('tshirt-div');
            await captureDataCopy(containersFront, canvasSide)
            
    }
    else {
        var containersFront = document.getElementById('tshirt-div');
        await captureDataCopy(containersFront, canvasSide)

        canvasSide = "back"
        // side change
            $("#tshirt-div-back").attr('data-type','enable');
            $("#tshirt-div").attr('data-type','disable');
            var containersBack = document.getElementById('tshirt-div-back');
            await captureDataCopy(containersBack, canvasSide)
    }

    var link = document.createElement('a');
    link.href = '#designed_popup';
    link.click();
	$('#drawingArea').removeClass('deSelect');
    $('#loadingBtn').hide();
    $('#captureButton').show();

});

async function captureDataCopy(container, side){
    await domtoimage.toPng(container)
        .then(function(dataUrl) {
            // var link = document.createElement('a');
            // link.download = 'canvas-image.png';
            // link.href = dataUrl;
            // link.click();
            // $('#tshirt-div-test').append(`<img src="${dataUrl}">`)
            $(`#designed-final-${side}`).attr('src', dataUrl)
            
    return true;
        })
        .catch(function(error) {
            console.error('Error capturing canvas image:', error);
            return false;
        });
}

$('#confirmDesign').on('click', function() {
    $('#loadingBtn').show();
    $('#confirmDesign').hide();
    var containers1 = document.getElementById('final-design');
    const downloadLink = document.getElementById('download-link');

    domtoimage.toBlob(containers1)
        .then(function(blob) {

            // Create a URL for the blob
        const url = URL.createObjectURL(blob);
        
        // Set the download link's attributes
        downloadLink.href = url;
        console.log(url);
        downloadLink.download = 'designed-product.png';
        
        // Display and trigger the download link
        downloadLink.style.display = 'block';
        downloadLink.click();
        
        // Clean up by revoking the object URL after download
        URL.revokeObjectURL(url);

    $('#loadingBtn').hide();
    $('#confirmDesign').show();
    downloadLink.style.display = 'none';
    const post_name = $('#design_post').data('post');
    window.open(`${site_data.site_url}product/${post_name}`, '')
        })
        .catch(function(error) {
            console.error('Error capturing canvas image:', error);
        });
});




// When the user selects a picture that has been added and press the DEL key
// The object will be removed !


// Define as node the T-Shirt Div
})
	
