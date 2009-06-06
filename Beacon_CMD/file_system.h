#define SETUP_FILE "D:/Beacon Master Folder/Beacon_CMD/config.txt"
class ReadFile
{
	public:
		bool success;
		std::map<unsigned long int, std::string> data_map;
		std::string data_content;
		ReadFile(std::string filename);
		bool GetLines();
		bool GetData();
	private:
	       std::ifstream *file_observed;
};
