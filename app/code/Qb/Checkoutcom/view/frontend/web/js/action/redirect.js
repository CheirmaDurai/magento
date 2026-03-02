/*jshint jquery:true*/
define(
    [
        'jquery',
        'Magento_Checkout/js/model/full-screen-loader',
        'mage/url'
    ],
    function ($, fullScreenLoader, mageUrl) {
        'use strict';
        return {
            checkoutcomRedirectControllerUrl: function() {
                fullScreenLoader.startLoader();

                var redirectUrl = mageUrl.build('checkoutcom/redirect/index');
                $.mage.redirect(redirectUrl);
            }
        };
    }
);


