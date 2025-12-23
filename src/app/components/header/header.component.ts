import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { AuthService } from '../../core/services/auth.service';
import { CartService } from '../../core/services/cart.service';
import { Observable } from 'rxjs';

@Component({
  selector: 'app-header',
  standalone: true,
  imports: [CommonModule, RouterModule],
  templateUrl: './header.component.html',
  styleUrls: ['./header.component.css']
})
export class HeaderComponent implements OnInit {
  isAuthenticated$: Observable<boolean>;
  cartCount$: Observable<number>;
  
  constructor(
    private authService: AuthService,
    private cartService: CartService
  ) {
    this.isAuthenticated$ = this.authService.isAuthenticated$;
    this.cartCount$ = this.cartService.cartCount$;
  }
  
  ngOnInit(): void {
    // Подписываемся на обновления количества товаров в корзине
    this.cartService.getCartCount().subscribe();
  }

  logout(): void {
    this.authService.logout();
  }
}