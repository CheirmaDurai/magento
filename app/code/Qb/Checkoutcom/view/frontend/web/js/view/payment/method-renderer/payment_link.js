define(
    [
        'Magento_Checkout/js/view/payment/default'
    ],
    function (Component) {
        'use strict';
        return Component.extend({
            defaults: {
                template: 'Qb_Checkoutcom/payment/payment_link'
            },
            getTitle: function () {
                return this.item.title;
            },
            isActive: function() {
                return this.item.method === this.isChecked();
            }
        });
    }
);
