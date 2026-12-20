import java.util.*;
public class binaryToDecimal{
    public static void binToDecimal(int binNum){
        int myNum=binNum;
        int pow=0;
        int decNum=0;
        while(binNum>0){
            int lastDigit=binNum%10;
            decNum=decNum+(lastDigit*(int)Math.pow(2,pow));
            pow++;
            binNum=binNum/10;
        }
        System.out.println("decimal no " +myNum+ " is:"+decNum);
    }
    
    public static void main(String[] args) {
        Scanner sc=new Scanner(System.in);
        System.out.println("enter your decimal number:");
        int n=sc.nextInt();
        binToDecimal(n);
    }
}