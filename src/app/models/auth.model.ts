export interface User {
  customer_id: number;
  first_name: string;
  last_name: string;
  email: string;
  phone: string | null;
  created_at: string;
}

export interface LoginRequest {
  email: string;
  password: string;
}

export interface RegisterRequest {
  first_name: string;
  last_name: string;
  email: string;
  password: string;
  phone?: string;
}

export interface AuthResponse {
  success: boolean;
  message: string;
  customer: User;
  isLoggedIn?: boolean;
}

export interface AuthCheckResponse {
  success: boolean;
  isLoggedIn: boolean;
  customer?: User;
}