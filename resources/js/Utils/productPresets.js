export const VARIANT_QUICK_PRESETS = [
    {
        key: 'apparel',
        label: '+ Color & Size',
        options: [
            { name: 'Color', values: ['Black', 'White', 'Blue'] },
            { name: 'Size', values: ['S', 'M', 'L', 'XL'] },
        ],
    },
    {
        key: 'color',
        label: '+ Color Only',
        options: [
            { name: 'Color', values: ['Black', 'White', 'Red', 'Blue'] },
        ],
    },
    {
        key: 'size',
        label: '+ Size Only',
        options: [
            { name: 'Size', values: ['S', 'M', 'L', 'XL', 'XXL'] },
        ],
    },
    {
        key: 'shoe_size',
        label: '+ Shoe Size',
        options: [
            { name: 'Size', values: ['39', '40', '41', '42', '43', '44'] },
        ],
    },
    {
        key: 'storage',
        label: '+ Storage',
        options: [
            { name: 'Storage', values: ['64GB', '128GB', '256GB', '512GB'] },
        ],
    },
    {
        key: 'ram_storage',
        label: '+ RAM & Storage',
        options: [
            { name: 'RAM', values: ['8GB', '16GB'] },
            { name: 'Storage', values: ['256GB', '512GB', '1TB'] },
        ],
    },
    {
        key: 'weight',
        label: '+ Weight / Pack',
        options: [
            { name: 'Weight', values: ['250g', '500g', '1kg', '2kg'] },
        ],
    },
    {
        key: 'volume',
        label: '+ Volume',
        options: [
            { name: 'Volume', values: ['100ml', '250ml', '500ml', '1L'] },
        ],
    },
    {
        key: 'flavor',
        label: '+ Flavor',
        options: [
            { name: 'Flavor', values: ['Original', 'Vanilla', 'Chocolate', 'Strawberry'] },
        ],
    },
    {
        key: 'material',
        label: '+ Material',
        options: [
            { name: 'Material', values: ['Cotton', 'Polyester', 'Leather', 'Steel'] },
        ],
    },
];

export const WARRANTY_PRESETS = [
    { days: 0, label: 'None' },
    { days: 7, label: '7 Days' },
    { days: 30, label: '30 Days' },
    { days: 90, label: '90 Days' },
    { days: 180, label: '6 Months' },
    { days: 365, label: '1 Year' },
    { days: 730, label: '2 Years' },
    { days: 1095, label: '3 Years' },
];
