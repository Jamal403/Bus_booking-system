import java.util.Scanner;
public class Question3{
    public int addition(int a, int b){
       return (a+b);
    }

    public void myMethod(){
      System.out.println("Adding two intergers");
    }

  public static void main(String[] args) {
    Scanner input=new Scanner(System.in);
    System.out.print("Enter the fisrt number: ");
    int i=input.nextInt();
    System.out.print("Enter the second number: ");
    int j=input.nextInt();
    Question3 object= new Question3();
    object.myMethod();
    System.out.println(object.addition(i,j));
  }
}
