import { Injectable } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';


@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private apiUrl = 'http://localhost:3002';

  constructor(private http: HttpClient) {}

  // Общие методы для всех запросов
  get<T>(endpoint: string, params?: any): Observable<T> {
    const options = {
      params: this.createParams(params),
      withCredentials: true // Важно для сессий PHP
    };
    return this.http.get<T>(`${this.apiUrl}/${endpoint}`, options);
  }

  post<T>(endpoint: string, data: any): Observable<T> {
    return this.http.post<T>(`${this.apiUrl}/${endpoint}`, data, {
      withCredentials: true // Важно для сессий PHP
    });
  }

  put<T>(endpoint: string, data: any): Observable<T> {
    return this.http.put<T>(`${this.apiUrl}/${endpoint}`, data, {
      withCredentials: true // Важно для сессий PHP
    });
  }

  delete<T>(endpoint: string, params?: any): Observable<T> {
    const options = {
      params: this.createParams(params),
      withCredentials: true // Важно для сессий PHP
    };
    return this.http.delete<T>(`${this.apiUrl}/${endpoint}`, options);
  }

  // Создание HttpParams из объекта
  private createParams(params: any): HttpParams {
    let httpParams = new HttpParams();
    if (params) {
      Object.keys(params).forEach(key => {
        if (params[key] !== undefined && params[key] !== null) {
          httpParams = httpParams.set(key, params[key].toString());
        }
      });
    }
    return httpParams;
  }
}