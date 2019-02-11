<?php
/*
  Template Name: Stripe Payment
 */



require_once "config.php";
?>
<?php get_header(); ?>
<!--Main Banner-->
<section class="inner-banner margin-top">
    <div class="bg-wrap">
        <?php
        if (has_post_thumbnail())
            the_post_thumbnail('full');
        else {
            ?>
            <img src="<?php bloginfo('template_directory'); ?>/images/inner-banner.jpg"  width="1349" height="174" alt="">
<?php } ?>   
    </div>
    <div class="container">
        <div class="description">
            <h1 class="heading"><?php the_title(); ?></h1>
        </div>
    </div>
</section>

<!--Content-->
<!--Content-->
<section class="content-sec blue-bg">
    <div class="container">
        <div class="PaymentForm">
            <div class="row">
                <div class="col-xs-12 col-md-8">
                    <div class="form-field">

                        <div id="error-message"></div>

                        <form id="frmStripePayment" method="post" action="<?php bloginfo('template_directory') ?>/stripepayment/thankyou.php">

                            <input  type='hidden' name='item_name' value='Test Product'>



                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Order Id:<span
                                            id="item_number" class="info"></span></label>
                                </div>
                                <div class="col-lg-9">
                                    <input type="text" id="item_number" name="item_number" value='' class="demoInputBox">
                                </div>
                            </div>



                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Amount:</label> <span
                                        id="amount" class="info"></span></label>

                                </div>
                                <div class="col-lg-9">		
                                    <input type="text" id="amount" name="amount" value='' class="demoInputBox">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Currency:</label> <span
                                        id="amount" class="info"></span></label>
                                </div>
                                <div class="col-lg-9">
                                    <select id="currency_code" name="currency_code" class="demoInputBox">
                                        <option value="USD">USD</option>
                                        <option value="CAD">CAD</option>			  
                                    </select>

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Card Holder Name:</label> <span
                                        id="card-holder-name-info" class="info"></span></label>
                                </div>
                                <div class="col-lg-9">
                                    <input type="text" id="name" name="name"
                                           class="demoInputBox">
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Email:</label> <span id="email-info"
                                                                class="info"></span></label>
                                </div>
                                <div class="col-lg-9">
                                    <input type="text" id="email" name="email" class="demoInputBox">
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Card Number:</label> <span
                                        id="card-number-info" class="info"></span></label>
                                </div>
                                <div class="col-lg-9">
                                    <input  type="text" id="card-number" name="card-number" class="demoInputBox">
                                </div>
                            </div>



                            <div class="row">
                                <div class="col-lg-3">
                                    <label class="blank">&nbsp;</label>
                                </div>
                                <div class="col-lg-9">
                                    <div class="row">
                                        <div class="col-md-6"> 
                                            <select name="month" id="month"
                                                    class="demoSelectBox">

                                                <option value="">Expiry Month</option>
<?php for ($i = 1; $i <= 9; $i++) { ?>
                                                    <option value="<?php echo '0' . $i ?>"><?php echo '0' . $i ?></option>

<?php } ?>
                                                <option value="10">10</option>
                                                <option value="11">11</option>
                                                <option value="12">12</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <select name="year" id="year"
                                                    class="demoSelectBox">
                                                <option value="">Expiry Year</option>
                                                <?php for ($i = 18; $i <= 30; $i++) { ?>                           
                                                    <option value="<?php echo $i ?>"><?php echo '20' . $i ?></option>
<?php } ?>

                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="row">
                                <div class="col-lg-3">
                                    <label>CVV:<span id="cvv-info"
                                                     class="info"></span></label>
                                </div>
                                <div class="col-xs-12 col-sm-4 col-lg-3">
                                    <input type="text" name="cvc" id="cvc" class="demoInputBox cvv-input">
                                </div>
                            </div>



                            <div class="row">
                                <div class="col-lg-3">
                                    <label class="blank">&nbsp;</label>
                                </div>
                                <div class="col-lg-9">
                                    <div class="btn input-btn">
                                        <input type="submit" name="pay_now" value="Submit" id="submit-btn"  onClick="stripePay(event);">


                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">  <div id="loader">
                                        <img alt="loader" src="<?php bloginfo('template_directory'); ?>/stripepayment/LoaderIcon.gif">
                                    </div></div></div>

                        </form>
                        <div class="test-data">
                            <h3>Test Card Information</h3>
                            <p>Use these test card numbers with valid expiration month
                                / year and CVC code for testing with this demo.</p>
                            <table class="tutorial-table" cellspacing="0" cellpadding="0" width="100%">
                                <tr>
                                    <th>CARD NUMBER</th>
                                    <th>BRAND</th>
                                </tr>
                                <tr>
                                    <td>4242424242424242</td>
                                    <td>Visa</td>
                                </tr>
                                <tr>
                                    <td>4000056655665556</td>
                                    <td>Visa (debit)</td>
                                </tr>



                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
<?php get_footer(); ?>
<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
<script src="https://code.jquery.com/jquery-3.3.1.min.js" type="text/javascript"></script>   
<script>
                                     function cardValidation() {
                                         var valid = true;
                                         var name = $('#name').val();
                                         var email = $('#email').val();
                                         var cardNumber = $('#card-number').val();
                                         var month = $('#month').val();
                                         var year = $('#year').val();
                                         var cvc = $('#cvc').val();

                                         $("#error-message").html("").hide();

                                         if (name.trim() == "") {
                                             valid = false;
                                         }
                                         if (email.trim() == "") {
                                             valid = false;
                                         }
                                         if (cardNumber.trim() == "") {
                                             valid = false;
                                         }

                                         if (month.trim() == "") {
                                             valid = false;
                                         }
                                         if (year.trim() == "") {
                                             valid = false;
                                         }
                                         if (cvc.trim() == "") {
                                             valid = false;
                                         }

                                         if (valid == false) {
                                             $("#error-message").html("All Fields are required").show();
                                         }

                                         return valid;
                                     }
//set your publishable key
                                     Stripe.setPublishableKey("<?php echo STRIPE_PUBLISHABLE_KEY; ?>");

//callback to handle the response from stripe
                                     function stripeResponseHandler(status, response) {
                                         if (response.error) {
                                             //enable the submit button
                                             $("#submit-btn").show();
                                             $("#loader").css("display", "none");
                                             //display the errors on the form
                                             $("#error-message").html(response.error.message).show();
                                         } else {
                                             //get token id
                                             var token = response['id'];
                                             //insert the token into the form
                                             $("#frmStripePayment").append("<input type='hidden' name='token' value='" + token + "' />");
                                             //submit form to the server

                                             $("#frmStripePayment").submit();
                                         }
                                     }
                                     function stripePay(e) {
                                         e.preventDefault();
                                         var valid = cardValidation();

                                         if (valid == true) {
                                             $("#submit-btn").hide();
                                             $("#loader").css("display", "inline-block");
                                             Stripe.createToken({
                                                 number: $('#card-number').val(),
                                                 cvc: $('#cvc').val(),
                                                 exp_month: $('#month').val(),
                                                 exp_year: $('#year').val()
                                             }, stripeResponseHandler);

                                             //submit from callback
                                             return false;
                                         }
                                     }
</script>
<style type="text/css">




    .form-field  .error {
        background-color: #FF6600;
        padding: 8px 10px;
        border-radius: 4px;
        font-size: 0.9em;
    }

    .form-field .success {
        background-color: #c3c791;
        padding: 8px 10px;
        border-radius: 4px;
        font-size: 0.9em;
    }

    .form-field .info {
        font-size: .8em;
        color: #FF6600;
        letter-spacing: 2px;
        padding-left: 5px;
    }




    .form-field #error-message {
        margin: 0px 0px 10px 0px;
        padding: 5px 25px;
        border-radius: 4px;
        line-height: 25px;
        font-size: 0.9em;
        color: #ca3e3e;
        border: #ca3e3e 1px solid;
        display: none;
        width: 300px;
    }

    .form-field #success-message {
        margin: 0px 0px 10px 0px;
        padding: 5px 25px;
        border-radius: 4px;
        line-height: 25px;
        font-size: 0.9em;
        color: #3da55d;
        border: #43b567 1px solid;
        width: 300px;
    }

    .form-field .display-none {
        display:none;
    }

    .form-field #response-container {
        padding: 40px 20px;
        width: 270px;
        text-align:center;
    }


    .form-field .ack-message {
        font-size: 1.5em;
        margin-bottom: 20px;
    }

    .form-field #response-container.success {
        border-top: #b0dad3 2px solid;
        background: #e9fdfa;
    }

    .form-field #response-container.error {
        border-top: #c3b4b4 2px solid;
        background: #f5e3e3;
    }

    .form-field .img-response {
        margin-bottom: 30px;
    }

    .form-field #loader {
        display: none;
    }

    .form-field #loader img {
        width: 45px;
        vertical-align: middle;
    }
</style>
