define([
    'Magento_Checkout/js/view/payment/default'
], function (Component) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Qb_CheckoutPaymentGateway/payment/checkoutpayment'
        },
        getTitle: function () {
            return this.item.title;
        },
        isActive: function() {
            //alert(this.item.method);
            //alert(this.isChecked());
            return this.item.method === this.isChecked();
        }
    });
});
