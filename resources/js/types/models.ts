export type Customer = {
    id: number;
    name: string;
    email: string | null;
    phone: string | null;
    address: string | null;
    invoices_count?: number;
    created_at: string;
    updated_at: string;
};

export type ProductType = 'product' | 'service';

export type BusinessProfile = {
    name: string;
    address: string | null;
};

export type CurrencyConfig = {
    code: string;
    symbol: string;
    decimal_places: number;
};

export type Product = {
    id: number;
    name: string;
    slug: string;
    sku: string;
    barcode: string | null;
    type: ProductType;
    price: string;
    cost_price: string;
    description: string | null;
    summary: string | null;
    image_path: string | null;
    image_url: string | null;
    image_alt: string | null;
    image_width: number | null;
    image_height: number | null;
    sort_order: number;
    is_published: boolean;
    is_featured: boolean;
    show_price: boolean;
    category_id: number | null;
    unit_id: number | null;
    tax_rate_id: number | null;
    track_stock: boolean;
    is_active: boolean;
    category?: { id: number; name: string } | null;
    invoice_items_count?: number;
    created_at: string;
    updated_at: string;
};

export type CategoryOption = {
    id: number;
    name: string;
};

export type UnitOption = {
    id: number;
    name: string;
    code: string;
};

export type TaxRateOption = {
    id: number;
    name: string;
    rate: string;
};

export type ProductCategory = {
    id: number;
    parent_id: number | null;
    name: string;
    slug: string;
    sort_order: number;
    is_active: boolean;
    is_published: boolean;
    products_count?: number;
    parent?: { id: number; name: string } | null;
    created_at: string;
    updated_at: string;
};

export type Unit = {
    id: number;
    name: string;
    code: string;
    base_unit_id: number | null;
    factor: string;
    is_active: boolean;
    products_count?: number;
    base_unit?: { id: number; name: string; code: string } | null;
    created_at: string;
    updated_at: string;
};

export type TaxRate = {
    id: number;
    name: string;
    rate: string;
    is_inclusive: boolean;
    is_active: boolean;
    products_count?: number;
    created_at: string;
    updated_at: string;
};

export type InvoiceStatus = 'draft' | 'sent' | 'paid';

export type OrderStatus =
    | 'sent'
    | 'queued'
    | 'printing'
    | 'packaging'
    | 'ready'
    | 'done';

export type DiscountType = 'none' | 'percent' | 'amount';

export type Invoice = {
    id: number;
    customer_id: number;
    number: string;
    status: InvoiceStatus;
    paid_at: string | null;
    order_status: OrderStatus;
    order_status_label: string;
    fulfillment: 'pickup' | 'shipment' | null;
    model_name: string | null;
    model_mime: string | null;
    model_size: number | null;
    issue_date: string;
    due_date: string | null;
    subtotal: string;
    discount_type: DiscountType;
    discount_value: string;
    discount_amount: string;
    tax_amount: string;
    total_amount: string;
    notes: string | null;
    items_count?: number;
    customer?: {
        id: number;
        name: string;
        email?: string | null;
        phone?: string | null;
        address?: string | null;
    } | null;
    created_at: string;
    updated_at: string;
};

export type InvoiceLine = {
    product_id: number | null;
    quantity: string;
    unit_price: string;
    tax_rate: string;
};

export type InvoiceLineOutput = InvoiceLine & {
    id: number;
    description: string;
    line_total: string;
};

export type InvoiceProductOption = {
    id: number;
    name: string;
    sku: string;
    price: string;
    tax_rate: number;
};

export type CustomerOption = {
    id: number;
    name: string;
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

export type ExpenseCategoryOption = {
    id: number;
    name: string;
    is_active: boolean;
    sort_order: number;
    expenses_count?: number;
};

export type PaymentMethodOption = {
    id: number;
    name: string;
};

export type Expense = {
    id: number;
    expense_category_id: number | null;
    payment_method_id: number | null;
    user_id: number | null;
    expense_date: string;
    vendor: string | null;
    description: string;
    amount: string;
    tax_amount: string;
    reference: string | null;
    notes: string | null;
    receipt_name: string | null;
    receipt_mime: string | null;
    receipt_size: number | null;
    category?: { id: number; name: string } | null;
    payment_method?: { id: number; name: string } | null;
    created_at: string;
    updated_at: string;
};
