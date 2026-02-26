define(
    [
        'Magento_Checkout/js/view/payment/default',
        'Qb_Checkoutcom/js/action/redirect'
    ],
    function (Component, redirectAction) {
        'use strict';
        return Component.extend({
            defaults: {
                redirectAfterPlaceOrder: false,
                template: 'Qb_Checkoutcom/payment/payment_link'
            },
            getTitle: function () {
                return this.item.title;
            },
            isActive: function() {
                return this.item.method === this.isChecked();
            },
            afterPlaceOrder: function () {
                redirectAction.checkoutcomRedirectControllerUrl();
            }
        });
    }
);
