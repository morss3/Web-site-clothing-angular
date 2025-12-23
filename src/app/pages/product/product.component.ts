// import { Component, OnInit } from '@angular/core';
// import { CommonModule } from '@angular/common';
// import { RouterModule, ActivatedRoute } from '@angular/router';

// import { CartService } from '../../core/services/cart.service';
// import { Product, ProductImage } from '../../models/product.model';
// import { AddToCartRequest } from '../../models/cart.model';
// import { HeaderComponent } from '../../components/header/header.component';
// import { FooterComponent } from '../../components/footer/footer.component';
// import { ProductsService } from '../../core/services/product.service';

// @Component({
//   selector: 'app-product',
//   standalone: true,
//   imports: [CommonModule, RouterModule, HeaderComponent, FooterComponent],
//   templateUrl: './product.component.html',
//   styleUrls: ['./product.component.css']
// })
// export class ProductComponent implements OnInit {
//   product: Product | null = null;
//   relatedProducts: Product[] = [];
  
//   loading = false;
//   loadingRelated = false;
//   errorMessage = '';
  
//   // Для галереи изображений
//   selectedImageIndex = 0;
  
//   // Для выбора размера
//   selectedSizeId: number | null = null;
  
//   // Для добавления в корзину
//   quantity = 1;
//   addingToCart = false;
//   addToCartError = '';

//   constructor(
//     private productsService: ProductsService,
//     private cartService: CartService,
//     private route: ActivatedRoute
//   ) {}

//   ngOnInit(): void {
//     this.route.params.subscribe(params => {
//       const productId = +params['id'];
//       if (productId) {
//         this.loadProduct(productId);
//       }
//     });
//   }

//   loadProduct(productId: number): void {
//     this.loading = true;
//     this.errorMessage = '';
//     this.product = null;
    
//     this.productsService.getProductById(productId).subscribe({
//       next: (product) => {
//         this.product = product;
        
//         // Выбираем первый доступный размер по умолчанию
//         if (product.sizes.length > 0) {
//           const availableSize = product.sizes.find(size => size.quantity > 0);
//           this.selectedSizeId = availableSize ? availableSize.size_id : product.sizes[0].size_id;
//         }
        
//         this.loading = false;
        
//         // Загружаем похожие товары
//         this.loadRelatedProducts(product.category_id, product.product_id);
//       },
//       error: (error) => {
//         this.errorMessage = 'Ошибка при загрузке товара';
//         this.loading = false;
//         console.error(error);
//       }
//     });
//   }

//   loadRelatedProducts(categoryId: number, excludeProductId: number): void {
//     this.loadingRelated = true;
//     this.productsService.getProductsByCategory(categoryId).subscribe({
//       next: (products) => {
//         this.relatedProducts = products
//           .filter(p => p.product_id !== excludeProductId)
//           .slice(0, 4);
//         this.loadingRelated = false;
//       },
//       error: () => {
//         this.loadingRelated = false;
//       }
//     });
//   }

//   selectImage(index: number): void {
//     this.selectedImageIndex = index;
//   }

//   selectSize(sizeId: number): void {
//     this.selectedSizeId = sizeId;
//     this.addToCartError = '';
//   }

//   increaseQuantity(): void {
//     if (!this.product || !this.selectedSizeId) return;
    
//     const selectedSize = this.product.sizes.find(size => size.size_id === this.selectedSizeId);
//     if (selectedSize && this.quantity < selectedSize.quantity) {
//       this.quantity++;
//     }
//   }

//   decreaseQuantity(): void {
//     if (this.quantity > 1) {
//       this.quantity--;
//     }
//   }

//   getSelectedSize(): any {
//     if (!this.product || !this.selectedSizeId) return null;
//     return this.product.sizes.find(size => size.size_id === this.selectedSizeId);
//   }

//   getMaxQuantity(): number {
//     const selectedSize = this.getSelectedSize();
//     return selectedSize ? selectedSize.quantity : 0;
//   }

//   formatPrice(price: number): string {
//     return new Intl.NumberFormat('ru-RU', {
//       style: 'currency',
//       currency: 'RUB',
//       minimumFractionDigits: 0,
//       maximumFractionDigits: 2
//     }).format(price);
//   }

//   addToCart(): void {
//     if (!this.product || !this.selectedSizeId) {
//       this.addToCartError = 'Выберите размер';
//       return;
//     }

//     const selectedSize = this.getSelectedSize();
//     if (!selectedSize) {
//       this.addToCartError = 'Выбранный размер недоступен';
//       return;
//     }

//     if (selectedSize.quantity === 0) {
//       this.addToCartError = 'Товар выбранного размера отсутствует в наличии';
//       return;
//     }

//     if (this.quantity > selectedSize.quantity) {
//       this.addToCartError = `Максимальное количество: ${selectedSize.quantity}`;
//       return;
//     }

//     this.addingToCart = true;
//     this.addToCartError = '';

//     const request: AddToCartRequest = {
//       product_id: this.product.product_id,
//       size_id: this.selectedSizeId,
//       quantity: this.quantity
//     };

//     this.cartService.addToCart(request).subscribe({
//       next: () => {
//         this.addingToCart = false;
//         // Можно показать сообщение об успехе
//       },
//       error: (error) => {
//         this.addToCartError = error.message || 'Ошибка при добавлении в корзину';
//         this.addingToCart = false;
//       }
//     });
//   }
// }


import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule, ActivatedRoute } from '@angular/router';

import { CartService } from '../../core/services/cart.service';
import { Product, ProductImage } from '../../models/product.model';
import { AddToCartRequest } from '../../models/cart.model';
import { ProductsService } from '../../core/services/product.service';
import { HeaderComponent } from '../../components/header/header.component';
import { FooterComponent } from '../../components/footer/footer.component';

@Component({
  selector: 'app-product',
  standalone: true,
  imports: [CommonModule, RouterModule, HeaderComponent, FooterComponent],
  templateUrl: './product.component.html',
  styleUrls: ['./product.component.css']
})
export class ProductComponent implements OnInit {
  product: Product | null = null;
  relatedProducts: Product[] = [];
  
  loading = false;
  loadingRelated = false;
  errorMessage = '';
  
  // Для галереи изображений
  selectedImageIndex = 0;
  
  // Для выбора размера
  selectedSizeId: number | null = null;
  
  // Для добавления в корзину
  quantity = 1;
  addingToCart = false;
  addToCartError = '';

  constructor(
    private productsService: ProductsService,
    private cartService: CartService,
    private route: ActivatedRoute
  ) {}

  ngOnInit(): void {
    this.route.params.subscribe(params => {
      const productId = +params['id'];
      if (productId) {
        this.loadProduct(productId);
      }
    });
  }

  loadProduct(productId: number): void {
    this.loading = true;
    this.errorMessage = '';
    this.product = null;
    
    this.productsService.getProductById(productId).subscribe({
      next: (product) => {
        this.product = product;
        
        // Выбираем первый доступный размер по умолчанию
        if (product.sizes.length > 0) {
          const availableSize = product.sizes.find(size => size.quantity > 0);
          this.selectedSizeId = availableSize ? availableSize.size_id : product.sizes[0].size_id;
        }
        
        this.loading = false;
        
        // Загружаем похожие товары
        this.loadRelatedProducts(product.category_id, product.product_id);
      },
      error: (error) => {
        this.errorMessage = 'Ошибка при загрузке товара';
        this.loading = false;
        console.error(error);
      }
    });
  }

  loadRelatedProducts(categoryId: number, excludeProductId: number): void {
    this.loadingRelated = true;
    this.productsService.getProductsByCategory(categoryId).subscribe({
      next: (products) => {
        this.relatedProducts = products
          .filter(p => p.product_id !== excludeProductId)
          .slice(0, 4);
        this.loadingRelated = false;
      },
      error: () => {
        this.loadingRelated = false;
      }
    });
  }

  selectImage(index: number): void {
    this.selectedImageIndex = index;
  }

  selectSize(sizeId: number): void {
    this.selectedSizeId = sizeId;
    this.addToCartError = '';
  }

  increaseQuantity(): void {
    if (!this.product || !this.selectedSizeId) return;
    
    const selectedSize = this.product.sizes.find(size => size.size_id === this.selectedSizeId);
    if (selectedSize && this.quantity < selectedSize.quantity) {
      this.quantity++;
    }
  }

  decreaseQuantity(): void {
    if (this.quantity > 1) {
      this.quantity--;
    }
  }

  getSelectedSize(): any {
    if (!this.product || !this.selectedSizeId) return null;
    return this.product.sizes.find(size => size.size_id === this.selectedSizeId);
  }

  getMaxQuantity(): number {
    const selectedSize = this.getSelectedSize();
    return selectedSize ? selectedSize.quantity : 0;
  }

  formatPrice(price: number): string {
    return new Intl.NumberFormat('ru-RU', {
      style: 'currency',
      currency: 'RUB',
      minimumFractionDigits: 0,
      maximumFractionDigits: 2
    }).format(price);
  }

  addToCart(): void {
    if (!this.product || !this.selectedSizeId) {
      this.addToCartError = 'Выберите размер';
      return;
    }

    const selectedSize = this.getSelectedSize();
    if (!selectedSize) {
      this.addToCartError = 'Выбранный размер недоступен';
      return;
    }

    if (selectedSize.quantity === 0) {
      this.addToCartError = 'Товар выбранного размера отсутствует в наличии';
      return;
    }

    if (this.quantity > selectedSize.quantity) {
      this.addToCartError = `Максимальное количество: ${selectedSize.quantity}`;
      return;
    }

    this.addingToCart = true;
    this.addToCartError = '';

    const request: AddToCartRequest = {
      product_id: this.product.product_id,
      size_id: this.selectedSizeId,
      quantity: this.quantity
    };

    this.cartService.addToCart(request).subscribe({
      next: () => {
        this.addingToCart = false;
        // Можно показать сообщение об успехе
      },
      error: (error) => {
        this.addToCartError = error.message || 'Ошибка при добавлении в корзину';
        this.addingToCart = false;
      }
    });
  }

  // Добавляем геттер для безопасного доступа к size_guide
  get sizeGuide(): string | null {
    return this.product?.size_guide || null;
  }
}