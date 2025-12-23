export interface Product {
  product_id: number;
  category_id: number;
  name: string;
  description: string;
  price: number;
  discount_price: number | null;
  sku: string;
  quantity: number;
  size_guide?: string | null;
  is_active: boolean;
  created_at: string;
  category_name: string;
  main_image: string | null;
  images: ProductImage[];
  sizes: ProductSize[];
  current_price: number;
  has_discount: boolean;
}

export interface ProductImage {
  image_id: number;
  product_id: number;
  image_url: string;
  is_main: boolean;
  sort_order: number;
}

export interface ProductSize {
  size_id: number;
  product_id: number;
  size_name: string;
  quantity: number;
}

export interface ProductFilters {
  category_id?: number;
  in_stock?: boolean;
  search?: string;
}