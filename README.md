# Infrangible Catalog Product Name

Shows the values of attributes before and after the name of products, for example the brand before and the size of the
package after it: "**Brand** Flour 5 kg". The name itself is not changed, so it stays short in the admin area.

## Where the name is extended

- In product lists: categories, search results, related products and widgets.
- In the heading of the product page.
- In the cart, the checkout, orders and their emails. This can be turned off. Orders keep the name that the product had
  when it was ordered.

The page title for search engines, the breadcrumbs and the names in the admin area stay the same.

## Configuration

Stores > Configuration > Infrangible Solutions > Product Name, per store view:

- **Before the Name** and **After the Name**: the attribute and whether its value is bold. Attributes with options show
  their labels. Without attribute, nothing is added.
- **In the Cart and in Orders**: on by default.

With the flat catalog, the attributes need the setting "Used in Product Listing" to appear in lists.

The additions have the CSS classes `product-name-prefix` and `product-name-suffix`.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-name
bin/magento module:enable Infrangible_CatalogProductName
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Catalog Product Name is licensed under the MIT License - see the LICENSE file for details.
