class Accounts {
    private String name;
    private double balance;
    
    public Accounts(String name, double balance){
    this.name = name;
    this.balance = balance;
    }
   //setter
    public void deposit(double amount){
    if(amount > 0){this.balance += amount;
    }else
    {
    System.out.println("Deposit amount must be positive.");
    }
    }
    
    //getter
    public String getName() {
    return name;}
    
    public double getBalance(){
    return balance;
    }

   //Account Test
    public class AccountTest {
    public static void main(String[] args){
        Accounts accounts1 = new Accounts("Alice", 5000);
        Accounts accounts2 = new Accounts("Bob", 3000);
        
        System.out.println(accounts1.getName() + "'s balance:" + accounts1.getBalance());
        System.out.println(accounts2.getName() + "'s balance:" + accounts2.getBalance());
        
        
    accounts1.deposit(2000);
    accounts2.deposit(1500);
    
    //Display updated balances
    System.out.println(accounts1.getName() + "'s updated balance:" + accounts1.getBalance());
    System.out.println(accounts2.getName() + "'s updated balance:" + accounts1.getBalance());
        
    
    }
    
}
}

