export interface Address {
  address_id: number;
  country: string;
  city: string;
  street: string;
  house_number: string;
  apartment: string | null;
  postal_code: string | null;
  is_default: boolean;
}

export interface OrderItem {
  order_item_id: number;
  product_id: number;
  size_id: number;
  quantity: number;
  price: number;
  discount_price: number | null;
  product_name: string;
  product_slug: string;
  size_name: string;
  product_image: string | null;
  item_total?: number;
}

export interface Order {
  order_id: number;
  order_number: string;
  status: 'pending' | 'processing' | 'shipped' | 'delivered' | 'cancelled';
  status_text: string;
  total_amount: number;
  payment_method: string;
  payment_status: 'pending' | 'paid' | 'failed' | 'refunded';
  payment_status_text: string;
  notes: string | null;
  created_at: string;
  items_count?: number;
  items?: OrderItem[];
  summary?: {
    subtotal: number;
    discount_total: number;
    total: number;
  };
  shipping_address?: {
    country: string;
    city: string;
    street: string;
    house_number: string;
    apartment: string | null;
    postal_code: string | null;
  };
}

export interface CheckoutRequest {
  shipping_address_id: number;
  payment_method: string;
  notes?: string;
}

export interface CheckoutResponse {
  success: boolean;
  message: string;
  order: Order;
}