export interface CartItem {
  cart_item_id: number;
  product_id: number;
  size_id: number;
  quantity: number;
  product_name: string;
  product_slug: string;
  price: number;
  discount_price: number | null;
  size_name: string;
  image_url: string | null;
  available_quantity: number;
  available_size_quantity: number;
  item_total: number;
}

export interface CartResponse {
  success: boolean;
  cart_id: string;
  items: CartItem[];
  summary: CartSummary;
}

export interface CartSummary {
  total_items: number;
  total_price: number;
  formatted_total: string;
}

export interface AddToCartRequest {
  product_id: number;
  size_id: number;
  quantity: number;
}

export interface UpdateCartRequest {
  cart_item_id: number;
  quantity: number;
}
// Добавить в конец файла
export interface CartOperationResponse {
  success: boolean;
  message: string;
  action?: string;
  cart_total_items?: number;
  quantity?: number;
}

export interface CartCountResponse {
  success: boolean;
  total_items: number;
  has_items: boolean;
}