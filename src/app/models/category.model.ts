export interface Category {
  category_id: number;
  name: string;
  parent_id: number | null;
  description: string | null;
  image: string | null;
  subcategories: Subcategory[];
}

export interface Subcategory {
  category_id: number;
  name: string;
  description: string | null;
  image: string | null;
}