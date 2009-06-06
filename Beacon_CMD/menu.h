enum MenuLevel {
     setup,
     home,
     exec
};
enum MenuUHCSetup {
	in,
	out,
	expire
};
class Menu {
      public:
             MenuLevel level;
			 MenuUHCSetup setuplevel;
             Menu(MenuLevel StartCat);
			 std::map<std::string, unsigned short int> setup_variables;	//(string index, minimal integer value)
             ~Menu();
             bool SetupCompleted;
             void Welcome();
             void text(std::string line, int tabs, int newline);
             void MainSwitchPanel();
             void MainMenuPanel();
             void MainSetupPanel();
             void MainExecPanel();
             void ErrorQuit();
             void InputLine();
             void HangTime(int WaitTime);
             unsigned short int StringToNumber(std::string Input);
			 bool UHCSetup();
			 void UHCShowSetup();
      private:
              std::string LastCommand;
};
