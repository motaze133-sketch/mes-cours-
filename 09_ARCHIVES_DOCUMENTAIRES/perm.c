#include <stdio.h>

int main() {
    int a, b;

    printf("Entrez deux valeurs a et b:");
    scanf("%d %d", &a, &b);

    printf("Avant l'echange, a= %d, b= %d \n",a,b);

    a=b;
    b=a;
    printf("Apres l'echange, a= %d, b= %d \n",a,b);

    return 0;
}
