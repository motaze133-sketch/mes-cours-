#include <stdio.h>

int main() {
    int a, b, c;

    printf("Entrez deux valeurs a et b:");
    scanf("%d %d", &a, &b);

    printf("Avant l'echange, a= %d, b= %d \n",a,b);

    c=a;
    a=b;
    b=c;
    printf("Apres l'echange, a= %d, b= %d \n",a,b);

    return 0;
}
